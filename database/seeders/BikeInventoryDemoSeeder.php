<?php

namespace Database\Seeders;

use App\Models\BikeCategory;
use App\Models\BikeModel;
use App\Models\BikeUnit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class BikeInventoryDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (
            ! app()->environment('local')
            || config('database.default') !== 'mysql'
            || config('database.connections.mysql.database') !== 'gowes'
        ) {
            throw new RuntimeException('Demo inventory seeding is allowed only for the local gowes database.');
        }

        $categories = [
            'mountain-trail' => ['Mountain & Trail', 'Built for climbs, descents, and technical off-road routes.'],
            'road-performance' => ['Road & Performance', 'Lightweight bikes for paved roads and longer rides.'],
            'gravel-adventure' => ['Gravel & Adventure', 'Versatile bikes for mixed surfaces and exploration.'],
            'urban-hybrid' => ['Urban & Hybrid', 'Practical choices for city rides and everyday routes.'],
            'bmx-freestyle' => ['BMX & Freestyle', 'Compact bikes for park sessions and freestyle riding.'],
        ];

        foreach ($categories as $slug => [$name, $description]) {
            BikeCategory::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => $description, 'status' => 'active']
            );
        }

        $models = [
            ['mountain-trail', 'Polygon', 'Xtrada 6', 'Trail-ready hardtail for climbs and rough paths.', 'MTB'],
            ['mountain-trail', 'Polygon', 'Siskiu D7', 'Full-suspension mountain bike for demanding trails.', 'MTB'],
            ['mountain-trail', 'Trek', 'Marlin 7', 'Versatile hardtail for singletrack and everyday use.', 'MTB'],
            ['road-performance', 'Polygon', 'Strattos S5', 'Responsive road bike for fast paved rides.', 'RDP'],
            ['road-performance', 'Trek', 'Domane AL 2', 'Comfort-focused road bike for longer distances.', 'RDP'],
            ['gravel-adventure', 'Polygon', 'Bend R2', 'Adventure bike for gravel roads and mixed terrain.', 'GRV'],
            ['gravel-adventure', 'Cannondale', 'Topstone 4', 'Gravel bike built for varied surfaces and day trips.', 'GRV'],
            ['urban-hybrid', 'Trek', 'FX 2 Disc', 'Flat-bar hybrid for fitness rides and city travel.', 'URB'],
            ['urban-hybrid', 'Giant', 'Escape 3', 'Everyday hybrid with an upright, approachable ride.', 'URB'],
            ['urban-hybrid', 'Tern', 'Link D8', 'Folding bike designed for compact urban storage.', 'URB'],
            ['bmx-freestyle', 'Sunday', 'Primer', 'Entry-level BMX for park riding and freestyle basics.', 'BMX'],
            ['bmx-freestyle', 'Polygon', 'Trid ZZ', 'Compact freestyle BMX for park and street sessions.', 'BMX'],
        ];

        foreach ($models as [$categorySlug, $brand, $name, $description, $prefix]) {
            $category = BikeCategory::where('slug', $categorySlug)->firstOrFail();
            $slug = Str::slug($brand.'-'.$name);
            $bikeModel = BikeModel::firstOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'brand' => $brand,
                    'name' => $name,
                    'description' => $description,
                    'image_path' => null,
                    'status' => 'active',
                ]
            );

            for ($unit = 1; $unit <= 2; $unit++) {
                $code = sprintf('GW-%s-%03d', $prefix, $bikeModel->id * 10 + $unit);

                BikeUnit::firstOrCreate(
                    ['inventory_code' => $code],
                    [
                        'bike_model_id' => $bikeModel->id,
                        'physical_condition' => 'good',
                        'status' => 'available',
                    ]
                );
            }
        }
    }
}
