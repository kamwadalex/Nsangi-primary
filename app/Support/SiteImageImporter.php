<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class SiteImageImporter
{
    public static function imagesDirectory(): string
    {
        return base_path('Images');
    }

    public static function import(
        string $sourceFilename,
        string $directory,
        ?string $destBasename = null,
        int $maxWidth = 1600
    ): ?string {
        $source = self::imagesDirectory().DIRECTORY_SEPARATOR.$sourceFilename;

        if (! File::exists($source)) {
            return null;
        }

        $maxWidth = match ($directory) {
            'settings' => match ($destBasename) {
                'hero_image', 'page_banner' => 1920,
                'about_image' => 1600,
                'head_teacher_photo' => 800,
                default => 1600,
            },
            'gallery' => 1200,
            'prefects' => 800,
            default => $maxWidth,
        };

        $quality = $directory === 'gallery' ? 72 : 80;

        return ImageOptimizer::importFromPath($source, $directory, $destBasename, $maxWidth, $quality);
    }
}