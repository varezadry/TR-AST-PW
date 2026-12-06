<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class AvatarImageOptimizer
{
    public const SIZE = 256;

    /** Potong persegi dari tengah, perkecil ke 256px, simpan sebagai WebP. */
    public function store(UploadedFile $upload): string
    {
        $image = (new ImageManager(new Driver))
            ->decodePath($upload->getRealPath())
            ->orient()
            ->cover(self::SIZE, self::SIZE)
            ->encode(new WebpEncoder(quality: 85, strip: true));

        $path = 'avatars/'.Str::uuid().'.webp';
        Storage::disk('public')->put($path, $image->toString());

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
