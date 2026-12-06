<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class ProductImageOptimizer
{
    public function store(UploadedFile $upload): string
    {
        $image = (new ImageManager(new Driver))
            ->decodePath($upload->getRealPath())
            ->orient()
            ->scaleDown(width: 1200, height: 1200)
            ->encode(new WebpEncoder(quality: 82, strip: true));

        $path = 'images/'.Str::uuid().'.webp';
        Storage::disk('public')->put($path, $image->toString());

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path && ! filter_var($path, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($path);
        }
    }
}
