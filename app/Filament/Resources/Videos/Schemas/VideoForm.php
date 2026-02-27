<?php

namespace App\Filament\Resources\Videos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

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
                FileUpload::make('file_path')
                    ->label('Video')
                    ->acceptedFileTypes(['video/*'])
                    ->visibility('public')
                    ->disk('bunnycdn')
                    ->deleteUploadedFileUsing(function ($file) {
                        Storage::disk('bunnycdn')->delete($file);
                    })
                    ->nullable()
                    ->removeUploadedFileButtonPosition('right')
                    ->downloadable()
                    ->imagePreviewHeight('100px')
                    ->columnSpanFull()
                    ->openable(),
            ]);
    }
}
