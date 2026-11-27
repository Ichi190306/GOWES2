<?php

namespace Tests\Feature;

use App\Models\BikeCategory;
use App\Models\BikeModel;
use App\Models\BikeUnit;
use App\Models\RentalRate;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class BikeInventoryTest extends TestCase
{
    use RefreshDatabase;

    private int $modelSequence = 0;

    public function test_feature_tests_use_the_dedicated_mysql_database(): void
    {
        $this->assertSame('gowes_test', DB::connection()->getDatabaseName());
    }

    public function test_guest_and_customer_cannot_access_admin_inventory(): void
    {
        $this->get('/admin/categories')->assertRedirect(route('login'));
        $this->post('/admin/categories', ['name' => 'Guest category'])->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get('/admin/categories')
            ->assertForbidden();

        $this->post('/admin/categories', ['name' => 'Customer category'])
            ->assertForbidden();
    }

    public function test_admin_can_create_update_and_filter_categories(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/admin/categories', [
                'name' => 'Mountain Bikes',
                'description' => 'Trail and mountain riding.',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = BikeCategory::where('name', 'Mountain Bikes')->firstOrFail();
        $this->assertSame('mountain-bikes', $category->slug);
        $this->assertSame('active', $category->status);

        $this->put("/admin/categories/{$category->id}", [
            'name' => 'Trail Bikes',
            'description' => 'Updated category.',
            'status' => 'inactive',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('bike_categories', [
            'id' => $category->id,
            'name' => 'Trail Bikes',
            'slug' => 'trail-bikes',
            'status' => 'inactive',
        ]);

        $this->get('/admin/categories?status=inactive')
            ->assertOk()
            ->assertSee('Trail Bikes');
    }

    public function test_duplicate_category_name_is_rejected(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        BikeCategory::create(['name' => 'Road', 'slug' => 'road', 'status' => 'active']);

        $this->from('/admin/categories/create')
            ->post('/admin/categories', ['name' => 'Road'])
            ->assertSessionHasErrors('name');
    }

    public function test_category_cannot_be_deactivated_while_active_models_exist(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $category = $this->createCategory();
        $this->createModel($category);

        $this->from("/admin/categories/{$category->id}/edit")
            ->put("/admin/categories/{$category->id}", [
                'name' => $category->name,
                'description' => '',
                'status' => 'inactive',
            ])
            ->assertSessionHasErrors('status');

        $this->assertSame('active', $category->fresh()->status);
    }

    public function test_admin_can_create_update_and_deactivate_a_bike_model(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $category = $this->createCategory();

        $this->post('/admin/bike-models', [
            'category_id' => $category->id,
            'brand' => 'Polygon',
            'name' => 'Xtrada 6',
            'description' => 'Trail hardtail.',
            'status' => 'active',
        ])->assertRedirect(route('admin.bike-models.index'));

        $bikeModel = BikeModel::where('name', 'Xtrada 6')->firstOrFail();
        $this->assertSame($category->id, $bikeModel->category_id);
        $this->assertSame('polygon-xtrada-6', $bikeModel->slug);

        $this->put("/admin/bike-models/{$bikeModel->id}", [
            'category_id' => $category->id,
            'brand' => 'Polygon',
            'name' => 'Xtrada 6',
            'description' => 'Updated description.',
            'status' => 'inactive',
        ])->assertRedirect(route('admin.bike-models.index'));

        $this->assertDatabaseHas('bike_models', [
            'id' => $bikeModel->id,
            'status' => 'inactive',
        ]);
    }

    public function test_model_must_have_active_category_to_be_active(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $category = $this->createCategory(['status' => 'inactive']);

        $this->from('/admin/bike-models/create')
            ->post('/admin/bike-models', [
                'category_id' => $category->id,
                'brand' => 'Polygon',
                'name' => 'Inactive Parent Model',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('category_id');
    }

    public function test_catalog_displays_the_global_rental_rates(): void
    {
        $category = $this->createCategory();
        $bikeModel = $this->createModel($category);

        $this->get('/bikes')
            ->assertOk()
            ->assertSee('Empat jam pertama')
            ->assertSee('Rp 35.000')
            ->assertSee('Setiap jam tambahan')
            ->assertSee('Rp 10.000')
            ->assertSee('Tarif maksimal 7–24 jam')
            ->assertSee('Rp 60.000')
            ->assertDontSee('Booking is not available in this phase.')
            ->assertDontSee('Online booking is not part of this phase.');

        $this->get('/bikes/'.$bikeModel->slug)
            ->assertOk()
            ->assertSee('Rp 35.000')
            ->assertSee('Rp 10.000')
            ->assertSee('Rp 60.000')
            ->assertDontSee('Availability for selected dates will be added with online booking.')
            ->assertSee('Masuk untuk memesan');
    }

    public function test_database_rejects_nonpositive_global_rental_rates(): void
    {
        $this->expectException(QueryException::class);

        RentalRate::create([
            'rate_key' => 'invalid_rate',
            'label' => 'Invalid rate',
            'amount' => '0.00',
        ]);
    }

    public function test_duplicate_model_within_a_category_is_rejected(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $category = $this->createCategory();
        $this->createModel($category, ['brand' => 'Polygon', 'name' => 'Duplicate Model']);

        $this->from('/admin/bike-models/create')
            ->post('/admin/bike-models', [
                'category_id' => $category->id,
                'brand' => 'Polygon',
                'name' => 'Duplicate Model',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('name');
    }

    public function test_generated_model_slugs_remain_unique_between_categories(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $firstCategory = $this->createCategory(['name' => 'Trail', 'slug' => 'trail']);
        $secondCategory = $this->createCategory(['name' => 'Road', 'slug' => 'road']);

        foreach ([$firstCategory, $secondCategory] as $category) {
            $this->post('/admin/bike-models', [
                'category_id' => $category->id,
                'brand' => 'Polygon',
                'name' => 'Strattos',
                'status' => 'active',
            ])->assertRedirect(route('admin.bike-models.index'));
        }

        $this->assertSame(2, BikeModel::where('brand', 'Polygon')->where('name', 'Strattos')->count());
        $this->assertNotSame(
            BikeModel::where('category_id', $firstCategory->id)->value('slug'),
            BikeModel::where('category_id', $secondCategory->id)->value('slug')
        );
    }

    public function test_admin_can_create_update_and_filter_bike_units(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $category = $this->createCategory();
        $bikeModel = $this->createModel($category);

        $this->post('/admin/bike-units', [
            'bike_model_id' => $bikeModel->id,
            'inventory_code' => 'GW-MTB-001',
            'physical_condition' => 'good',
            'status' => 'available',
            'notes' => 'Internal note.',
        ])->assertRedirect(route('admin.bike-units.index'));

        $unit = BikeUnit::where('inventory_code', 'GW-MTB-001')->firstOrFail();
        $this->assertSame($bikeModel->id, $unit->bike_model_id);

        $this->put("/admin/bike-units/{$unit->id}", [
            'bike_model_id' => $bikeModel->id,
            'inventory_code' => 'GW-MTB-001',
            'physical_condition' => 'fair',
            'status' => 'maintenance',
            'notes' => 'Needs inspection.',
        ])->assertRedirect(route('admin.bike-units.index'));

        $this->get('/admin/bike-units?status=maintenance&condition=fair')
            ->assertOk()
            ->assertSee('GW-MTB-001');
    }

    public function test_admin_inventory_list_and_form_pages_render(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $category = $this->createCategory();
        $bikeModel = $this->createModel($category);
        $bikeUnit = BikeUnit::create([
            'bike_model_id' => $bikeModel->id,
            'inventory_code' => 'GW-RENDER-001',
            'physical_condition' => 'good',
            'status' => 'available',
        ]);

        foreach ([
            '/admin/categories',
            '/admin/categories/create',
            "/admin/categories/{$category->id}/edit",
            '/admin/bike-models',
            '/admin/bike-models/create',
            "/admin/bike-models/{$bikeModel->id}/edit",
            '/admin/bike-units',
            '/admin/bike-units/create',
            "/admin/bike-units/{$bikeUnit->id}/edit",
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_duplicate_inventory_code_and_invalid_unit_states_are_rejected(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $category = $this->createCategory();
        $bikeModel = $this->createModel($category);
        BikeUnit::create([
            'bike_model_id' => $bikeModel->id,
            'inventory_code' => 'GW-UNIQUE-001',
            'physical_condition' => 'good',
            'status' => 'available',
        ]);

        $this->from('/admin/bike-units/create')
            ->post('/admin/bike-units', [
                'bike_model_id' => $bikeModel->id,
                'inventory_code' => 'GW-UNIQUE-001',
                'physical_condition' => 'good',
                'status' => 'available',
            ])
            ->assertSessionHasErrors('inventory_code');

        $this->from('/admin/bike-units/create')
            ->post('/admin/bike-units', [
                'bike_model_id' => $bikeModel->id,
                'inventory_code' => 'GW-INVALID-001',
                'physical_condition' => 'broken',
                'status' => 'on_loan',
            ])
            ->assertSessionHasErrors(['physical_condition', 'status']);
    }

    public function test_catalog_lists_only_active_models_from_active_categories(): void
    {
        $activeCategory = $this->createCategory();
        $inactiveCategory = $this->createCategory(['name' => 'Hidden category', 'slug' => 'hidden-category', 'status' => 'inactive']);
        $activeBike = $this->createModel($activeCategory, ['name' => 'Visible Bike']);
        $this->createModel($activeCategory, ['name' => 'Hidden Model', 'status' => 'inactive']);
        $this->createModel($inactiveCategory, ['name' => 'Hidden Category Bike']);

        $this->get('/bikes')
            ->assertOk()
            ->assertSee('Visible Bike')
            ->assertDontSee('Hidden Model')
            ->assertDontSee('Hidden Category Bike');

        $this->get('/bikes/'.$activeBike->slug)->assertOk()->assertSee('Visible Bike');
        $this->get('/bikes/'.BikeModel::where('name', 'Hidden Model')->value('slug'))->assertNotFound();
    }

    public function test_catalog_reports_only_operational_unit_counts_and_hides_internal_data(): void
    {
        $category = $this->createCategory();
        $bikeModel = $this->createModel($category, ['name' => 'Catalog Bike']);
        foreach (['available', 'maintenance', 'inactive'] as $index => $status) {
            BikeUnit::create([
                'bike_model_id' => $bikeModel->id,
                'inventory_code' => 'GW-PRIVATE-00'.($index + 1),
                'physical_condition' => 'good',
                'status' => $status,
                'notes' => 'PRIVATE MAINTENANCE NOTE',
            ]);
        }

        $this->get('/bikes')
            ->assertOk()
            ->assertSee('1 unit operasional')
            ->assertDontSee('GW-PRIVATE-001')
            ->assertDontSee('PRIVATE MAINTENANCE NOTE');

        $this->get('/bikes/'.$bikeModel->slug)
            ->assertOk()
            ->assertSee('1 unit operasional')
            ->assertDontSee('GW-PRIVATE-001')
            ->assertDontSee('PRIVATE MAINTENANCE NOTE');
    }

    public function test_catalog_search_category_filter_and_pagination_work(): void
    {
        $category = $this->createCategory(['name' => 'Road', 'slug' => 'road']);
        $otherCategory = $this->createCategory(['name' => 'Urban', 'slug' => 'urban']);
        $this->createModel($otherCategory, ['brand' => 'Other', 'name' => 'Different Bike']);

        for ($index = 1; $index <= 13; $index++) {
            $this->createModel($category, [
                'brand' => 'RoadBrand',
                'name' => 'Road Model '.$index,
                'description' => 'Road catalogue test.',
            ]);
        }

        $this->get('/bikes?q=RoadBrand&category=road')
            ->assertOk()
            ->assertSee('Road Model 1')
            ->assertDontSee('Different Bike')
            ->assertSee('Selanjutnya');

        $this->get('/bikes?q=RoadBrand&category=road&page=2')
            ->assertOk()
            ->assertSee('Road Model 9');
    }

    public function test_admin_can_upload_and_replace_a_bike_model_image(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
        $category = $this->createCategory();

        $this->post('/admin/bike-models', [
            'category_id' => $category->id,
            'brand' => 'Image Brand',
            'name' => 'Image Bike',
            'status' => 'active',
            'image' => UploadedFile::fake()->image('bike.jpg'),
        ])->assertRedirect(route('admin.bike-models.index'));

        $bikeModel = BikeModel::where('name', 'Image Bike')->firstOrFail();
        $this->assertNotNull($bikeModel->image_path);
        Storage::disk('public')->assertExists($bikeModel->image_path);

        $oldPath = $bikeModel->image_path;
        $this->put("/admin/bike-models/{$bikeModel->id}", [
            'category_id' => $category->id,
            'brand' => $bikeModel->brand,
            'name' => $bikeModel->name,
            'description' => $bikeModel->description,
            'status' => $bikeModel->status,
            'image' => UploadedFile::fake()->image('replacement.webp'),
        ])->assertRedirect(route('admin.bike-models.index'));

        $bikeModel->refresh();
        $this->assertNotSame($oldPath, $bikeModel->image_path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($bikeModel->image_path);
    }

    public function test_invalid_svg_and_oversized_images_are_rejected(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $category = $this->createCategory();

        $base = [
            'category_id' => $category->id,
            'brand' => 'Upload Brand',
            'status' => 'active',
        ];

        $this->from('/admin/bike-models/create')
            ->post('/admin/bike-models', $base + [
                'name' => 'SVG Bike',
                'image' => UploadedFile::fake()->create('bike.svg', 10, 'image/svg+xml'),
            ])
            ->assertSessionHasErrors('image');

        $this->from('/admin/bike-models/create')
            ->post('/admin/bike-models', $base + [
                'name' => 'Text File Bike',
                'image' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('image');

        $this->from('/admin/bike-models/create')
            ->post('/admin/bike-models', $base + [
                'name' => 'Oversized Bike',
                'image' => UploadedFile::fake()->image('large.jpg')->size(2049),
            ])
            ->assertSessionHasErrors('image');
    }

    public function test_admin_can_remove_existing_model_image(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
        $category = $this->createCategory();
        $oldPath = 'bike-models/old-photo.jpg';
        Storage::disk('public')->put($oldPath, 'old');
        $bikeModel = $this->createModel($category, ['image_path' => $oldPath]);

        $this->put("/admin/bike-models/{$bikeModel->id}", [
            'category_id' => $category->id,
            'brand' => $bikeModel->brand,
            'name' => $bikeModel->name,
            'description' => $bikeModel->description,
            'status' => $bikeModel->status,
            'remove_image' => '1',
        ])->assertRedirect(route('admin.bike-models.index'));

        $this->assertNull($bikeModel->fresh()->image_path);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_inventory_resources_do_not_expose_hard_delete_routes(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->delete('/admin/categories/1')->assertMethodNotAllowed();
        $this->delete('/admin/bike-models/1')->assertMethodNotAllowed();
        $this->delete('/admin/bike-units/1')->assertMethodNotAllowed();
    }

    private function createCategory(array $attributes = []): BikeCategory
    {
        $sequence = BikeCategory::count() + 1;
        $name = $attributes['name'] ?? 'Category '.$sequence;

        return BikeCategory::create(array_merge([
            'name' => $name,
            'slug' => Str::slug($name).'-'.$sequence,
            'description' => 'Category description.',
            'status' => 'active',
        ], $attributes));
    }

    private function createModel(BikeCategory $category, array $attributes = []): BikeModel
    {
        $this->modelSequence++;
        $name = $attributes['name'] ?? 'Bike Model '.$this->modelSequence;
        $brand = $attributes['brand'] ?? 'Demo Brand';

        return BikeModel::create(array_merge([
            'category_id' => $category->id,
            'brand' => $brand,
            'name' => $name,
            'slug' => Str::slug($brand.'-'.$name).'-'.$this->modelSequence,
            'description' => 'Bike model description.',
            'status' => 'active',
        ], $attributes));
    }
}
