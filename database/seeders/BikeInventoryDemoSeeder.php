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
            throw new RuntimeException('Seeder inventaris demo hanya diizinkan untuk database gowes lokal.');
        }

        $categories = [
            'mountain-trail' => ['Mountain & Trail', 'Dirancang untuk tanjakan, turunan, dan jalur off-road teknis.'],
            'road-performance' => ['Road & Performance', 'Sepeda ringan untuk jalan beraspal dan perjalanan jarak jauh.'],
            'gravel-adventure' => ['Gravel & Adventure', 'Serbaguna untuk berbagai permukaan jalan dan perjalanan eksplorasi.'],
            'urban-hybrid' => ['Urban & Hybrid', 'Pilihan praktis untuk bersepeda di kota dan perjalanan harian.'],
            'bmx-freestyle' => ['BMX & Freestyle', 'Sepeda ringkas untuk berlatih di taman dan bersepeda freestyle.'],
        ];

        foreach ($categories as $slug => [$name, $description]) {
            BikeCategory::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => $description, 'status' => 'active']
            );
        }

        $models = [
            ['mountain-trail', 'Polygon', 'Xtrada 6', 'Sepeda hardtail siap untuk tanjakan dan jalur berbatu.', 'MTB'],
            ['mountain-trail', 'Polygon', 'Siskiu D7', 'Sepeda gunung full-suspension untuk jalur menantang.', 'MTB'],
            ['mountain-trail', 'Trek', 'Marlin 7', 'Sepeda hardtail serbaguna untuk singletrack dan penggunaan harian.', 'MTB'],
            ['road-performance', 'Polygon', 'Strattos S5', 'Sepeda jalan raya responsif untuk perjalanan cepat di jalan beraspal.', 'RDP'],
            ['road-performance', 'Trek', 'Domane AL 2', 'Sepeda jalan raya yang mengutamakan kenyamanan untuk jarak jauh.', 'RDP'],
            ['gravel-adventure', 'Polygon', 'Bend R2', 'Sepeda petualangan untuk jalan gravel dan berbagai medan.', 'GRV'],
            ['gravel-adventure', 'Cannondale', 'Topstone 4', 'Sepeda gravel untuk berbagai permukaan dan perjalanan sehari.', 'GRV'],
            ['urban-hybrid', 'Trek', 'FX 2 Disc', 'Sepeda hybrid setang datar untuk kebugaran dan perjalanan kota.', 'URB'],
            ['urban-hybrid', 'Giant', 'Escape 3', 'Sepeda hybrid harian dengan posisi berkendara tegak dan nyaman.', 'URB'],
            ['urban-hybrid', 'Tern', 'Link D8', 'Sepeda lipat yang dirancang agar ringkas disimpan di area perkotaan.', 'URB'],
            ['bmx-freestyle', 'Sunday', 'Primer', 'BMX tingkat pemula untuk berlatih di taman dan mempelajari freestyle.', 'BMX'],
            ['bmx-freestyle', 'Polygon', 'Trid ZZ', 'BMX freestyle ringkas untuk sesi di taman dan jalanan.', 'BMX'],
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
