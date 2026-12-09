<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use App\Models\Prefect;
use App\Models\Setting;
use App\Support\SiteImageImporter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class SiteImageSeeder extends Seeder
{
    public function run(): void
    {
        if (! File::isDirectory(SiteImageImporter::imagesDirectory())) {
            return;
        }

        $this->seedSettings();
        $this->seedGallery();
        $this->seedPrefectPhotos();
    }

    private function seedSettings(): void
    {
        $settings = [
            'hero_image' => 'Building for another hero.jpeg',
            'page_banner' => 'Building for another hero.jpeg',
            'about_image' => 'Building for another hero.jpeg',
            'head_teacher_photo' => 'HeadTeacherMessage.jpeg',
        ];

        foreach ($settings as $key => $source) {
            if (Setting::get($key)) {
                continue;
            }

            $path = SiteImageImporter::import($source, 'settings', $key);

            if ($path && ! Setting::get($key)) {
                Setting::set($key, $path);
            }
        }

        $this->seedBadgeLogo();
    }

    private function seedBadgeLogo(): void
    {
        if (Setting::get('logo')) {
            return;
        }

        $badgeCandidates = [
            public_path('images/school-badge.png'),
            public_path('favicon.jpeg'),
            storage_path('app/public/settings/school-badge.jpeg'),
            base_path('app/images/WhatsApp_Image_2026-06-12_at_11.59.01-removebg-preview.png'),
        ];

        $badgeSource = null;
        foreach ($badgeCandidates as $candidate) {
            if (File::exists($candidate) && File::size($candidate) > 0) {
                $badgeSource = $candidate;
                break;
            }
        }

        if (! $badgeSource) {
            return;
        }

        $badgeDir = storage_path('app/public/settings');
        File::ensureDirectoryExists($badgeDir);
        $badgeExtension = strtolower(pathinfo($badgeSource, PATHINFO_EXTENSION));
        $badgePath = $badgeDir.'/school-badge-bright.'.$badgeExtension;
        File::copy($badgeSource, $badgePath);
        if ($badgeExtension === 'jpeg' || $badgeExtension === 'jpg') {
            File::copy($badgeSource, public_path('favicon.jpeg'));
        }

        if (! Setting::get('logo')) {
            Setting::set('logo', 'settings/school-badge-bright.'.$badgeExtension);
        }
    }

    private function seedGallery(): void
    {
        $galleryItems = [
            [
                'title' => 'School Campus',
                'source' => 'Building for another hero.jpeg',
                'sort_order' => 1,
            ],
            [
                'title' => 'Our Pupils',
                'source' => 'WhatsApp Image 2026-12-08 at 14.00.53 (4).jpeg',
                'sort_order' => 2,
            ],
            [
                'title' => 'School Football Team',
                'source' => 'WhatsApp Image 2026-12-08 at 14.00.55.jpeg',
                'sort_order' => 3,
            ],
            [
                'title' => 'Pupils Talent Show',
                'source' => 'WhatsApp Image 2026-12-04 at 15.33.27d.jpeg',
                'sort_order' => 4,
            ],
            [
                'title' => 'School Presentation Day',
                'source' => 'WhatsApp Image 2026-12-08 at 14.00.55 (2).jpeg',
                'sort_order' => 5,
            ],
            [
                'title' => 'Dance and Creative Arts',
                'source' => 'WhatsApp Image 2026-12-08 at 14.00.55 (3).jpeg',
                'sort_order' => 6,
            ],
            [
                'title' => 'Cultural Performance',
                'source' => 'WhatsApp Image 2026-12-08 at 14.00.55 (4).jpeg',
                'sort_order' => 7,
            ],
            [
                'title' => 'Choir and Graduation',
                'source' => 'WhatsApp Image 2026-12-08 at 14.00.55 (1).jpeg',
                'sort_order' => 8,
            ],
        ];

        $namedGalleryFiles = File::files(SiteImageImporter::imagesDirectory());
        foreach ($namedGalleryFiles as $file) {
            if (! preg_match('/^gallery(\d+)\.(jpe?g|png|webp)$/i', $file->getFilename(), $matches)) {
                continue;
            }

            $number = (int) $matches[1];
            $galleryItems[] = [
                'title' => 'Gallery '.$number,
                'source' => $file->getFilename(),
                'sort_order' => 20 + $number,
            ];
        }

        usort($galleryItems, fn (array $a, array $b) => $a['sort_order'] <=> $b['sort_order']);

        foreach ($galleryItems as $item) {
            if (GalleryItem::query()->where('title', $item['title'])->exists()) {
                continue;
            }

            $path = SiteImageImporter::import($item['source'], 'gallery', $item['title']);

            if (! $path) {
                continue;
            }

            GalleryItem::firstOrCreate(
                ['title' => $item['title']],
                [
                    'image' => $path,
                    'sort_order' => $item['sort_order'],
                    'is_published' => true,
                ]
            );
        }
    }

    private function seedPrefectPhotos(): void
    {
        $prefectPhotos = [
            ['name' => 'Mark Ssebunya', 'is_current' => true, 'source' => 'Prefectsphoto1.jpeg'],
            ['name' => 'Faith Nalwanga', 'is_current' => true, 'source' => 'Prefectsphoto2.jpeg'],
            ['name' => 'Brian Mugisha', 'is_current' => true, 'source' => 'Prefectsphoto3.jpeg'],
            ['name' => 'Grace Nakato', 'is_current' => false, 'source' => 'Prefectsphoto4.jpeg'],
            ['name' => 'Daniel Okello', 'is_current' => false, 'source' => 'Prefectsphoto5.jpeg'],
        ];

        foreach ($prefectPhotos as $item) {
            $prefect = Prefect::query()
                ->where('name', $item['name'])
                ->where('is_current', $item['is_current'])
                ->whereNull('image')
                ->first();

            if (! $prefect) {
                continue;
            }

            $path = SiteImageImporter::import($item['source'], 'prefects', $item['name']);

            if (! $path) {
                continue;
            }

            $prefect->newQuery()
                ->whereKey($prefect->getKey())
                ->whereNull('image')
                ->update(['image' => $path]);
        }
    }
}