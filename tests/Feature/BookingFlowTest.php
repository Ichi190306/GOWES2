<?php

namespace Tests\Feature;

use App\Models\BikeCategory;
use App\Models\BikeModel;
use App\Models\BikeUnit;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\RentalRate;
use App\Models\User;
use App\Notifications\PaymentProofSubmitted;
use App\Services\BookingPricing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->enableQris();
    }

    public function test_feature_tests_use_gowes_test(): void
    {
        $this->assertSame('gowes_test', DB::connection()->getDatabaseName());
        $this->assertSame('gowes_test_app@127.0.0.1', DB::selectOne('SELECT CURRENT_USER() AS account')->account);
        $this->assertSame('+00:00', DB::selectOne('SELECT @@session.time_zone AS timezone')->timezone);
        $this->assertSame('UTC', config('app.timezone'));
        $this->assertSame('Asia/Jakarta', config('gowes.booking_timezone'));
    }

    public function test_customer_can_create_booking_with_server_calculated_price_and_snapshot(): void
    {
        $customer = User::factory()->create();
        $model = $this->createBookableModel();
        $pickup = $this->futurePickup();
        $token = (string) Str::uuid();

        $this->actingAs($customer)->post(route('bookings.store'), [
            'bike_model' => $model->slug,
            'pickup_at' => $pickup,
            'duration_hours' => 5,
            'submission_token' => $token,
            'confirm' => '1',
            'total_amount' => '1.00',
            'status' => 'confirmed',
            'bike_unit_id' => 99999,
            'customer_id' => User::factory()->admin()->create()->id,
        ])->assertRedirect();

        $booking = Booking::query()->with(['payment', 'bikeUnit'])->where('submission_token', $token)->firstOrFail();
        $this->assertSame($customer->id, $booking->customer_id);
        $this->assertSame('45000.00', $booking->total_amount);
        $this->assertSame(5, $booking->duration_hours);
        $this->assertSame($model->id, $booking->bikeUnit->bike_model_id);
        $this->assertSame(Booking::STATUS_PENDING_PAYMENT, $booking->status);
        $this->assertSame(Payment::STATUS_UNPAID, $booking->payment->status);
        $this->assertSame(35000, $booking->rate_snapshot['rates']['four_hours']);
        $this->assertMatchesRegularExpression('/^[0-9A-HJKMNP-TV-Z]{26}$/', $booking->public_reference);
        $this->assertSame(1, $booking->statusHistories()->count());
        $this->assertSame(1, $booking->payment->statusHistories()->count());
        $this->assertSame('UTC', $booking->created_at->timezoneName);
        $this->assertSame('UTC', $booking->payment_expires_at->timezoneName);
        $this->assertSame(900, $booking->payment_expires_at->timestamp - $booking->created_at->timestamp);
        $this->assertTrue($booking->payment_expires_at->lessThan($booking->pickup_at));
        $this->actingAs($customer)->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('Rp 45.000')
            ->assertDontSee('Rp 1,00');

        RentalRate::query()->where('rate_key', 'four_hours')->update(['amount' => '40000.00']);
        $this->assertSame('45000.00', $booking->fresh()->total_amount);
        $this->assertSame(35000, $booking->fresh()->rate_snapshot['rates']['four_hours']);
    }

    public function test_prices_follow_database_rates_for_each_approved_duration(): void
    {
        $pricing = app(BookingPricing::class);

        foreach ([4 => 35000, 5 => 45000, 6 => 55000, 7 => 60000, 24 => 60000] as $hours => $amount) {
            $this->assertSame($amount, $pricing->quote($hours)['total_amount']);
        }

        RentalRate::query()->where('rate_key', 'four_hours')->update(['amount' => '36000.00']);
        $this->expectException(ServiceUnavailableHttpException::class);
        $pricing->quote(4);
    }

    public function test_invalid_duration_is_rejected(): void
    {
        $customer = User::factory()->create();
        $model = $this->createBookableModel();

        $this->actingAs($customer)
            ->post(route('bookings.store'), [
                'bike_model' => $model->slug,
                'pickup_at' => $this->futurePickup(),
                'duration_hours' => 3,
                'submission_token' => (string) Str::uuid(),
                'confirm' => '1',
            ])
            ->assertRedirect(route('bookings.create', $model->slug))
            ->assertSessionHasErrors('duration_hours');
    }

    public function test_inactive_models_categories_and_non_operational_units_cannot_be_booked(): void
    {
        $customer = User::factory()->create();
        $inactiveModel = $this->createBookableModel(modelStatus: 'inactive');
        $inactiveCategory = $this->createBookableModel(categoryStatus: 'inactive');
        $maintenanceModel = $this->createBookableModel(unitStatus: 'maintenance');
        $inactiveUnitModel = $this->createBookableModel(unitStatus: 'inactive');

        foreach ([$inactiveModel, $inactiveCategory, $maintenanceModel, $inactiveUnitModel] as $model) {
            $this->actingAs($customer)->post(route('bookings.store'), [
                'bike_model' => $model->slug,
                'pickup_at' => $this->futurePickup(),
                'duration_hours' => 4,
                'submission_token' => (string) Str::uuid(),
                'confirm' => '1',
            ])->assertSessionHasErrors();
        }

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_overlapping_booking_is_rejected_but_adjacent_interval_is_allowed(): void
    {
        $customer = User::factory()->create();
        $model = $this->createBookableModel();
        $pickup = $this->futurePickup();
        $this->createBooking($customer, $model, $pickup);

        $overlap = date('Y-m-d\TH:i', strtotime($pickup) + (3 * 60 * 60) + (59 * 60));
        $this->actingAs($customer)
            ->post(route('bookings.store'), [
                'bike_model' => $model->slug,
                'pickup_at' => $overlap,
                'duration_hours' => 4,
                'submission_token' => (string) Str::uuid(),
                'confirm' => '1',
            ])
            ->assertRedirect(route('bookings.create', $model->slug))
            ->assertSessionHasErrors('availability');

        $adjacent = date('Y-m-d\TH:i', strtotime($pickup) + (4 * 60 * 60));
        $this->createBooking($customer, $model, $adjacent);
        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_cancelled_and_expired_bookings_do_not_block_availability(): void
    {
        $customer = User::factory()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());
        $this->actingAs($customer)->post(route('bookings.cancel', $booking))->assertRedirect();

        $this->createBooking($customer, $model, $this->futurePickup());
        $this->travel(16)->minutes();

        $quote = $this->actingAs($customer)->post(route('bookings.quote'), [
            'bike_model' => $model->slug,
            'pickup_at' => now(config('gowes.booking_timezone'))->addDay()->setTime(10, 0)->format('Y-m-d\TH:i'),
            'duration_hours' => 4,
            'submission_token' => (string) Str::uuid(),
        ]);
        $quote->assertOk()->assertViewHas('quote', fn (array $data) => $data['available_units'] === 1);

        $this->artisan('bookings:expire')->assertExitCode(0);
        $this->assertSame(Booking::STATUS_EXPIRED, Booking::query()->where('status', Booking::STATUS_EXPIRED)->firstOrFail()->status);
    }

    public function test_booking_submission_token_is_idempotent_for_the_owner(): void
    {
        $customer = User::factory()->create();
        $model = $this->createBookableModel();
        $token = (string) Str::uuid();
        $payload = [
            'bike_model' => $model->slug,
            'pickup_at' => $this->futurePickup(),
            'duration_hours' => 4,
            'submission_token' => $token,
            'confirm' => '1',
        ];

        $this->actingAs($customer)->post(route('bookings.store'), $payload)->assertRedirect();
        $this->post(route('bookings.store'), $payload)->assertRedirect();

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_customer_cannot_view_another_customers_booking_or_proof(): void
    {
        Storage::fake('local');
        $this->enableQris();
        $owner = User::factory()->create();
        $other = User::factory()->create();
        User::factory()->admin()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($owner, $model, $this->futurePickup());

        $this->actingAs($owner)->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->image('transfer.jpg'),
        ])->assertRedirect();

        $this->actingAs($other)->get(route('bookings.show', $booking))->assertForbidden();
        $this->get(route('payments.proof', $booking->payment))->assertForbidden();
    }

    public function test_customer_booking_pages_and_admin_queue_render_without_exposing_unit_code(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());
        Config::set('gowes.qris_image_path', null);

        $this->actingAs($customer)
            ->get(route('bookings.create', $model->slug))
            ->assertOk()
            ->assertSee('Rencanakan perjalanan');
        $this->post(route('bookings.quote'), [
            'bike_model' => $model->slug,
            'pickup_at' => $this->futurePickup(),
            'duration_hours' => 4,
            'submission_token' => (string) Str::uuid(),
        ])->assertOk()->assertSee('Tinjau pemesanan');
        $this->get(route('bookings.index'))->assertOk()->assertSee($booking->public_reference);
        $this->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('Informasi pembayaran belum tersedia')
            ->assertDontSee($booking->bikeUnit->inventory_code);

        $this->actingAs($admin)->get(route('admin.bookings.index'))->assertOk();
        $this->get(route('admin.payments.index', ['status' => 'all']))
            ->assertOk()
            ->assertSee($booking->public_reference);
        $this->get(route('admin.bookings.show', $booking))
            ->assertOk()
            ->assertSee($booking->bikeUnit->inventory_code);
    }

    public function test_customer_payment_page_shows_qris_and_friendly_price_without_raw_snapshot(): void
    {
        $customer = User::factory()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());
        Config::set('gowes.qris_image_path', 'images/payment/qris-gowes.png');

        $response = $this->actingAs($customer)->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('/images/payment/qris-gowes.png', false)
            ->assertSee('Netnot Store')
            ->assertSee('QRIS statis')
            ->assertSee('Masukkan nominal')
            ->assertSee('Kode booking')
            ->assertSee($booking->public_reference)
            ->assertSee('Durasi sewa: 4 jam')
            ->assertSee('Harga sewa:')
            ->assertSee('Total pembayaran:')
            ->assertSee('Rp 35.000')
            ->assertSee('Batas pembayaran')
            ->assertSee(
                $booking->payment_expires_at->copy()->setTimezone('Asia/Jakarta')->format('d/m/Y, H:i:s').' WIB'
            )
            ->assertSee('data-deadline="'.$booking->payment_expires_at->timestamp.'"', false);

        foreach ([
            'rate_snapshot',
            'rates',
            'four_hours',
            'additional_hour',
            'twenty_four_hours',
            'applied_rule',
            'duration_hours',
            'total_amount_rupiah',
        ] as $internalField) {
            $response->assertDontSee($internalField);
        }

        $this->assertSame(35000, $booking->fresh()->rate_snapshot['total_amount_rupiah']);
    }

    public function test_homepage_uses_gowes_content_instead_of_laravel_scaffold(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('GOWES')
            ->assertSee('Jelajahi kota')
            ->assertDontSee('Laravel');
    }

    public function test_payment_proof_is_private_and_admin_verification_is_atomic(): void
    {
        Storage::fake('local');
        $this->enableQris();
        $customer = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());

        $this->actingAs($customer)->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->image('my-proof.jpg'),
            'status' => 'verified',
        ])->assertRedirect();

        $booking->refresh()->load('payment');
        $this->assertSame(Payment::STATUS_SUBMITTED, $booking->payment->status);
        $this->assertSame(Booking::STATUS_PENDING_PAYMENT, $booking->status);
        $this->assertSame('qris', $booking->payment->method);
        $this->assertStringStartsWith('payment-proofs/'.$booking->id.'/', $booking->payment->proof_path);
        Storage::disk('local')->assertExists($booking->payment->proof_path);
        $this->actingAs($customer)->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('Bukti pembayaran berhasil dikirim!')
            ->assertSee('Terima kasih, Goweser!')
            ->assertSee('Menunggu Verifikasi')
            ->assertSee('Bukti pembayaran sudah diterima dan sedang diperiksa Admin.')
            ->assertSee($booking->public_reference)
            ->assertSee('Rp 35.000')
            ->assertSee('Lihat detail booking')
            ->assertSee('Tak sabar mengayuh, membakar lemak, dan menciptakan kenangan baru!')
            ->assertSee('@keyframes gowes-slide-down', false)
            ->assertSee('prefers-reduced-motion:reduce', false)
            ->assertSee('.gowes-toast-region { top:12px', false)
            ->assertDontSee('Netnot Store');
        $this->actingAs($admin)->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee($booking->public_reference)
            ->assertSee('Notifikasi pembayaran')
            ->assertSee('data-pending-payment-count="1"', false)
            ->assertSee('Pembayaran baru perlu diverifikasi')
            ->assertSee($customer->name)
            ->assertSee('Rp 35.000')
            ->assertSee('Waktu pengiriman')
            ->assertSee(route('admin.bookings.show', $booking), false)
            ->assertSee('admin-notification-menu[open] .admin-notification-popover', false)
            ->assertDontSee($booking->payment->proof_path);

        $notification = $admin->notifications()->where('type', PaymentProofSubmitted::class)->firstOrFail();
        $this->assertSame(User::class, $notification->notifiable_type);
        $this->assertArrayNotHasKey('proof_path', $notification->data);
        $this->assertArrayNotHasKey('proof_url', $notification->data);
        $this->assertSame(0, $customer->notifications()->count());
        $this->assertSame(1, $admin->notifications()->where('type', PaymentProofSubmitted::class)->count());

        $this->actingAs($customer)->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->image('retry-proof.jpg'),
        ])->assertSessionHasErrors('proof');
        $this->assertSame(1, $admin->notifications()->where('type', PaymentProofSubmitted::class)->count());

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($booking->public_reference);
        $this->post(route('logout'))->assertRedirect();
        $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($booking->public_reference);

        $this->actingAs($admin)->post(route('admin.bookings.verify-payment', $booking), [
            'reason' => 'Transfer amount and reference verified.',
        ])->assertRedirect();

        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
        $this->assertSame(Payment::STATUS_VERIFIED, $booking->payment->fresh()->status);
        $this->assertDatabaseHas('booking_status_histories', [
            'booking_id' => $booking->id,
            'to_status' => Booking::STATUS_CONFIRMED,
            'actor_user_id' => $admin->id,
        ]);
        $this->assertDatabaseHas('payment_status_histories', [
            'payment_id' => $booking->payment->id,
            'to_status' => Payment::STATUS_VERIFIED,
            'actor_user_id' => $admin->id,
        ]);
        $this->actingAs($admin)->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('data-pending-payment-count="0"', false);
        $this->actingAs($customer)->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('Pembayaran telah diverifikasi Admin.')
            ->assertDontSee('Netnot Store');
        $this->actingAs($admin)->get(route('admin.payments.proof', $booking->payment))->assertOk();
    }

    public function test_admin_rejection_requires_reason_and_customer_can_resubmit(): void
    {
        Storage::fake('local');
        $this->enableQris();
        $customer = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());
        $this->actingAs($customer)->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->image('first.jpg'),
        ])->assertRedirect();

        $this->actingAs($admin)->post(route('admin.bookings.reject-payment', $booking), [
            'reason' => '',
        ])->assertSessionHasErrors('reason');
        $this->post(route('admin.bookings.reject-payment', $booking), [
            'reason' => 'The transfer reference is unreadable.',
        ])->assertRedirect();

        $previousProof = $booking->payment->fresh()->proof_path;
        $this->actingAs($customer)->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->image('second.jpg'),
        ])->assertRedirect();

        $this->assertNotSame($previousProof, $booking->payment->fresh()->proof_path);
        $this->assertDatabaseHas('payment_status_histories', [
            'payment_id' => $booking->payment->id,
            'to_status' => Payment::STATUS_REJECTED,
            'proof_path_snapshot' => $previousProof,
        ]);
        $this->assertSame(2, $admin->notifications()->where('type', PaymentProofSubmitted::class)->count());
        $this->actingAs($admin)->get(route('admin.payments.index'))
            ->assertOk()
            ->assertSee('data-pending-payment-count="1"', false);
        Storage::disk('local')->assertExists($previousProof);
    }

    public function test_invalid_svg_and_oversized_payment_proof_are_rejected(): void
    {
        Storage::fake('local');
        $this->enableQris();
        $customer = User::factory()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());

        $this->actingAs($customer)->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->create('proof.svg', 20, 'image/svg+xml'),
        ])->assertSessionHasErrors('proof');
        $this->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->create('large.pdf', 5121, 'application/pdf'),
        ])->assertSessionHasErrors('proof');
        $this->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertDontSee('Bukti pembayaran berhasil dikirim!');
    }

    public function test_payment_proof_cannot_be_submitted_without_official_qris_asset(): void
    {
        Storage::fake('local');
        $customer = User::factory()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());
        Storage::fake('public');
        Config::set('gowes.qris_image_path', null);

        $this->actingAs($customer)->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->image('transfer.jpg'),
        ])->assertSessionHasErrors('proof');

        $this->assertSame(Payment::STATUS_UNPAID, $booking->payment->fresh()->status);
        $this->assertSame([], Storage::disk('local')->allFiles('payment-proofs/'.$booking->id));
    }

    public function test_proof_upload_rolls_back_when_no_admin_can_receive_notification(): void
    {
        Storage::fake('local');
        $this->enableQris();
        $customer = User::factory()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());

        $this->actingAs($customer)->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->image('proof.jpg'),
        ])->assertSessionHasErrors('proof');

        $this->assertSame(Payment::STATUS_UNPAID, $booking->payment->fresh()->status);
        $this->assertSame([], Storage::disk('local')->allFiles('payment-proofs/'.$booking->id));
        $this->assertDatabaseCount('notifications', 0);
        $this->get(route('bookings.show', $booking))->assertDontSee('Bukti pembayaran berhasil dikirim!');
    }

    public function test_existing_bank_transfer_booking_can_keep_using_its_configured_instructions(): void
    {
        Storage::fake('local');
        $customer = User::factory()->create();
        User::factory()->admin()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());
        $payment = $booking->payment;
        $payment->method = 'bank_transfer';
        $payment->save();
        Config::set('gowes.qris_image_path', null);
        Config::set('gowes.payment_instructions', 'Approved legacy transfer instructions.');

        $this->actingAs($customer)->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('Approved legacy transfer instructions.')
            ->assertDontSee('Netnot Store');
        $this->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->image('legacy-transfer.jpg'),
        ])->assertRedirect();

        $this->assertSame(Payment::STATUS_SUBMITTED, $booking->payment->fresh()->status);
        $this->assertSame('bank_transfer', $booking->payment->fresh()->method);
    }

    public function test_new_booking_is_not_created_without_official_qris_asset(): void
    {
        Storage::fake('public');
        Config::set('gowes.qris_image_path', null);
        $customer = User::factory()->create();
        $model = $this->createBookableModel();

        $this->actingAs($customer)->post(route('bookings.store'), [
            'bike_model' => $model->slug,
            'pickup_at' => $this->futurePickup(),
            'duration_hours' => 4,
            'submission_token' => (string) Str::uuid(),
            'confirm' => '1',
        ])->assertSessionHasErrors('confirm');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_guest_and_customer_cannot_use_admin_booking_actions(): void
    {
        $customer = User::factory()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());

        auth()->logout();
        $this->post(route('admin.bookings.verify-payment', $booking), ['reason' => 'Attempt'])->assertRedirect(route('login'));
        $this->actingAs($customer)
            ->post(route('admin.bookings.verify-payment', $booking), ['reason' => 'Attempt'])
            ->assertForbidden();
    }

    public function test_customer_cannot_cancel_confirmed_booking_but_admin_can_cancel_with_reason(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());
        $booking->status = Booking::STATUS_CONFIRMED;
        $booking->save();

        $this->actingAs($customer)->post(route('bookings.cancel', $booking))->assertForbidden();
        $this->actingAs($admin)->post(route('admin.bookings.cancel', $booking), [
            'reason' => 'Unit taken out of service.',
        ])->assertRedirect();
        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
    }

    public function test_expiration_command_is_idempotent_and_records_history(): void
    {
        $customer = User::factory()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());
        $this->travel(16)->minutes();

        $this->artisan('bookings:expire')->assertExitCode(0);
        $this->artisan('bookings:expire')->assertExitCode(0);

        $this->assertSame(Booking::STATUS_EXPIRED, $booking->fresh()->status);
        $this->assertSame(Payment::STATUS_EXPIRED, $booking->payment->fresh()->status);
        $this->assertSame(1, $booking->statusHistories()->where('to_status', Booking::STATUS_EXPIRED)->count());
        $this->assertSame(1, $booking->payment->statusHistories()->where('to_status', Payment::STATUS_EXPIRED)->count());
    }

    public function test_timely_submitted_proof_keeps_booking_and_unit_held_after_deadline(): void
    {
        Storage::fake('local');
        $this->enableQris();
        $customer = User::factory()->create();
        User::factory()->admin()->create();
        $model = $this->createBookableModel();
        $pickup = $this->futurePickup();
        $booking = $this->createBooking($customer, $model, $pickup);

        $this->actingAs($customer)->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->image('timely-proof.jpg'),
        ])->assertRedirect();
        $payment = $booking->payment->fresh();
        $payment->submitted_at = $booking->payment_expires_at;
        $payment->save();
        $this->post(route('bookings.cancel', $booking))->assertSessionHasErrors('booking');
        $this->assertSame(Booking::STATUS_PENDING_PAYMENT, $booking->fresh()->status);
        $this->travel(16)->minutes();

        $this->artisan('bookings:expire')->assertExitCode(0);
        $this->assertSame(Booking::STATUS_PENDING_PAYMENT, $booking->fresh()->status);
        $this->assertSame(Payment::STATUS_SUBMITTED, $booking->payment->fresh()->status);

        $quote = $this->actingAs($customer)->post(route('bookings.quote'), [
            'bike_model' => $model->slug,
            'pickup_at' => $pickup,
            'duration_hours' => 4,
            'submission_token' => (string) Str::uuid(),
        ]);
        $quote->assertOk()->assertViewHas('quote', fn (array $data) => $data['available_units'] === 0);
    }

    public function test_payment_proof_submitted_after_deadline_is_rejected_and_booking_expires(): void
    {
        Storage::fake('local');
        $this->enableQris();
        $customer = User::factory()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());
        $this->travel(16)->minutes();

        $this->actingAs($customer)->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->image('late-proof.jpg'),
        ])->assertSessionHasErrors('proof');
        $this->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('Pemesanan: Kedaluwarsa')
            ->assertDontSee('Netnot Store');

        $this->assertSame(Booking::STATUS_EXPIRED, $booking->fresh()->status);
        $this->assertSame(Payment::STATUS_EXPIRED, $booking->payment->fresh()->status);
        $this->assertSame([], Storage::disk('local')->allFiles('payment-proofs/'.$booking->id));
    }

    public function test_admin_can_verify_timely_proof_after_deadline(): void
    {
        Storage::fake('local');
        $this->enableQris();
        $customer = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());
        $this->actingAs($customer)->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->image('timely-proof.jpg'),
        ])->assertRedirect();

        $this->travel(16)->minutes();
        $this->actingAs($admin)->post(route('admin.bookings.verify-payment', $booking), [
            'reason' => 'Bukti tepat waktu telah diverifikasi.',
        ])->assertRedirect();

        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);
        $this->assertSame(Payment::STATUS_VERIFIED, $booking->payment->fresh()->status);
    }

    public function test_rejecting_timely_proof_after_deadline_expires_booking_and_releases_unit(): void
    {
        Storage::fake('local');
        $this->enableQris();
        $customer = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $model = $this->createBookableModel();
        $pickup = $this->futurePickup();
        $booking = $this->createBooking($customer, $model, $pickup);
        $this->actingAs($customer)->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->image('timely-proof.jpg'),
        ])->assertRedirect();

        $this->travel(16)->minutes();
        $this->actingAs($admin)->post(route('admin.bookings.reject-payment', $booking), [
            'reason' => 'Bukti tidak dapat diverifikasi.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame(Booking::STATUS_EXPIRED, $booking->fresh()->status);
        $this->assertSame(Payment::STATUS_REJECTED, $booking->payment->fresh()->status);
        $quote = $this->actingAs($customer)->post(route('bookings.quote'), [
            'bike_model' => $model->slug,
            'pickup_at' => $pickup,
            'duration_hours' => 4,
            'submission_token' => (string) Str::uuid(),
        ]);
        $quote->assertOk()->assertViewHas('quote', fn (array $data) => $data['available_units'] === 1);
    }

    public function test_admin_unit_cannot_be_made_unavailable_during_an_active_booking(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());
        $unit = $booking->bikeUnit;

        $this->actingAs($admin)->put(route('admin.bike-units.update', $unit), [
            'bike_model_id' => $model->id,
            'inventory_code' => $unit->inventory_code,
            'physical_condition' => $unit->physical_condition,
            'status' => 'maintenance',
            'notes' => 'Service needed',
        ])->assertSessionHasErrors('status');

        $this->assertSame('available', $unit->fresh()->status);
    }

    public function test_admin_cannot_make_unit_unavailable_while_timely_proof_is_under_review(): void
    {
        Storage::fake('local');
        $this->enableQris();
        $customer = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());
        $this->actingAs($customer)->post(route('bookings.payment-proof.store', $booking), [
            'proof' => UploadedFile::fake()->image('timely-proof.jpg'),
        ])->assertRedirect();
        $this->travel(16)->minutes();

        $unit = $booking->bikeUnit;
        $this->actingAs($admin)->put(route('admin.bike-units.update', $unit), [
            'bike_model_id' => $model->id,
            'inventory_code' => $unit->inventory_code,
            'physical_condition' => $unit->physical_condition,
            'status' => 'maintenance',
            'notes' => 'Service needed',
        ])->assertSessionHasErrors('status');

        $this->assertSame('available', $unit->fresh()->status);
    }

    public function test_admin_booking_search_status_and_local_date_filters_work(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $model = $this->createBookableModel();
        $booking = $this->createBooking($customer, $model, $this->futurePickup());
        $localDate = $booking->pickup_at->setTimezone(config('gowes.booking_timezone'))->format('Y-m-d');

        $this->actingAs($admin)
            ->get(route('admin.bookings.index', [
                'q' => $booking->public_reference,
                'status' => Booking::STATUS_PENDING_PAYMENT,
                'from' => $localDate,
                'to' => $localDate,
            ]))
            ->assertOk()
            ->assertSee($booking->public_reference);

        $this->get(route('admin.bookings.index', ['status' => Booking::STATUS_CONFIRMED]))
            ->assertOk()
            ->assertDontSee($booking->public_reference);
    }

    private function createBookableModel(
        string $unitStatus = 'available',
        string $modelStatus = 'active',
        string $categoryStatus = 'active'
    ): BikeModel {
        $suffix = Str::lower(Str::random(8));
        $category = BikeCategory::create([
            'name' => 'Category '.$suffix,
            'slug' => 'category-'.$suffix,
            'status' => $categoryStatus,
        ]);
        $model = BikeModel::create([
            'category_id' => $category->id,
            'brand' => 'GOWES',
            'name' => 'Test Bike '.$suffix,
            'slug' => 'test-bike-'.$suffix,
            'status' => $modelStatus,
        ]);
        BikeUnit::create([
            'bike_model_id' => $model->id,
            'inventory_code' => 'GW-'.strtoupper($suffix),
            'physical_condition' => 'good',
            'status' => $unitStatus,
        ]);

        return $model;
    }

    private function createBooking(User $customer, BikeModel $model, string $pickup, int $duration = 4): Booking
    {
        $this->actingAs($customer)->post(route('bookings.store'), [
            'bike_model' => $model->slug,
            'pickup_at' => $pickup,
            'duration_hours' => $duration,
            'submission_token' => (string) Str::uuid(),
            'confirm' => '1',
        ])->assertRedirect();

        return Booking::query()->latest('id')->firstOrFail();
    }

    private function futurePickup(): string
    {
        return now(config('gowes.booking_timezone'))
            ->addDay()
            ->setTime(10, 0)
            ->format('Y-m-d\TH:i');
    }

    private function enableQris(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('payment/qris-test.png', 'test-only-official-asset');
        Config::set('gowes.qris_image_path', 'payment/qris-test.png');
    }
}
