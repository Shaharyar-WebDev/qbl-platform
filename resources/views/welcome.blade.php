<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Qabil</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach (App\Models\Video::all() as $video)
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                    @if ($video->file_path)
                        <div class="aspect-video w-full bg-black">
                            <iframe
                                src="https://iframe.mediadelivery.net/embed/{{ config('filesystems.disks.bunny_stream.library_id') }}/{{ $video->file_path }}?autoplay=false&responsive=true&preload=false"
                                loading="lazy"
                                class="w-full h-full"
                                allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture"
                                allowfullscreen>
                            </iframe>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</body>

</html>
