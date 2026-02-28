<?php

namespace App\Filament\Resources\Videos\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class VideoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                // FileUpload::make('file_path')
                //     ->label('Video')
                //     ->directory('videos')
                //     ->disk('public')
                //     ->visibility('public')
                //     ->deleteUploadedFileUsing(function ($file) {
                //         Storage::disk('public')->delete($file);
                //     })
                //     ->nullable()
                //     ->removeUploadedFileButtonPosition('right')
                //     ->downloadable()
                //      ->acceptedFileTypes(['video/*'])
                //     ->columnSpanFull()
                //     ->openable(),
                // FileUpload::make('file_path')
                //     ->label('Video')
                //     // ->directory('videos')
                //     ->disk('bunnycdn') // now uploads to Bunny.net
                //     ->acceptedFileTypes(['video/*'])
                //     ->visibility('public') // optional, depends on your pull zone
                //     ->deleteUploadedFileUsing(function ($file) {
                //         Storage::disk('bunnycdn')->delete($file);
                //     })
                //     ->nullable()
                //     ->removeUploadedFileButtonPosition('right')
                //     ->downloadable()
                //     ->columnSpanFull()
                //     ->openable(),
                Section::make()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        FileUpload::make('file_path')
                            ->label('Video')
                            ->acceptedFileTypes(['video/*'])
                            ->visibility('public')
                            ->nullable()
                            ->previewable(false)
                            ->removeUploadedFileButtonPosition('right')
                            ->imagePreviewHeight('100px')
                            ->saveUploadedFileUsing(function ($file) {
                                $client = new Client();
                                $libraryId = config('filesystems.disks.bunny_stream.library_id');
                                $apiKey    = config('filesystems.disks.bunny_stream.api_key');

                                // Step 1: Create video object → get GUID
                                $response = $client->post("https://video.bunnycdn.com/library/{$libraryId}/videos", [
                                    'headers' => [
                                        'AccessKey'    => $apiKey,
                                        'Content-Type' => 'application/json',
                                    ],
                                    'json' => ['title' => $file->getClientOriginalName()],
                                ]);

                                $videoId = json_decode($response->getBody(), true)['guid'];

                                // Step 2: Upload the actual file using the GUID
                                $client->put("https://video.bunnycdn.com/library/{$libraryId}/videos/{$videoId}", [
                                    'headers' => [
                                        'AccessKey'    => $apiKey,
                                        'Content-Type' => 'application/octet-stream',
                                    ],
                                    'body'    => fopen($file->getRealPath(), 'r'),
                                    'timeout' => 0,
                                ]);

                                $file->delete();

                                // Return GUID — stored in file_path
                                return $videoId;
                            }),
                        TextEntry::make('video_preview')
                            ->label('Current Video')
                            ->hintAction(Action::make('deleteVideo')
                                ->label('Delete Video')
                                ->color('danger')
                                ->visible(fn($record) => filled($record?->file_path))
                                ->link()
                                ->requiresConfirmation()
                                ->action(function ($record) {

                                    $client = new Client();
                                    $libraryId = config('filesystems.disks.bunny_stream.library_id');
                                    $apiKey = config('filesystems.disks.bunny_stream.api_key');

                                    $client->delete(
                                        "https://video.bunnycdn.com/library/{$libraryId}/videos/{$record->file_path}",
                                        [
                                            'headers' => [
                                                'AccessKey' => $apiKey,
                                            ],
                                        ]
                                    );

                                    $record->update(['file_path' => null]);

                                    Notification::make('video_deleted')->title('Video deleted')->success()->send();
                                }))
                            ->visible(fn($record) => filled($record?->file_path))
                            ->state(function ($record) {

                                $libraryId = config('filesystems.disks.bunny_stream.library_id');
                                $guid = $record->file_path;

                                return new HtmlString("
            <iframe
                src='https://iframe.mediadelivery.net/embed/{$libraryId}/{$guid}'
                style='width:100%; aspect-ratio:16/9; border-radius:8px;'
                frameborder='0'
                allow='accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture;'
                allowfullscreen>
            </iframe>
        ");
                            }),
                    ]),
            ]);
    }
}
