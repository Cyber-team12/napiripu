<?php

namespace Tests\Feature;

use App\Models\Commission;
use App\Models\User;
use App\Support\SafeCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CommissionWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'customer', string $name = 'Customer Commission'): User
    {
        return User::create([
            'name' => $role === 'admin' ? 'Admin NAPIRIPU' : $name,
            'email' => uniqid($role.'_').'@example.com',
            'password' => 'secret1234',
            'role' => $role,
            'phone' => '081234567890',
        ]);
    }

    public function test_commission_page_renders_official_pricelist_and_initial_selection(): void
    {
        $response = $this->get(route('commission.index', [
            'type' => 'normal',
            'style' => 'full_body',
        ]));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Customer/Commission')
            ->has('porto.CHIBI', 13)
            ->has('porto.NORMAL', 8)
            ->where('porto.CHIBI.1.jenis', 'CHIBI')
            ->where('porto.CHIBI.1.name', 'Twilly & Bandana Scarf NCT127')
            ->missing('porto.CHIBI.1.show_on_home')
            ->where('porto.CHIBI.0.img', fn ($path) => str_starts_with($path, 'images/'))
            ->where('initialSelection.type', 'normal')
            ->where('initialSelection.style', 'full_body')
            ->where('pricelist.chibi.0.price', 55000)
            ->where('pricelist.chibi.1.price', 70000)
            ->where('pricelist.chibi.2.price', 85000)
            ->where('pricelist.normal.0.price', 55000)
            ->where('pricelist.normal.1.price', 90000)
            ->where('pricelist.normal.2.price', 120000)
        );
    }

    public function test_customer_can_submit_complete_commission_form_with_rush_accessories_and_references(): void
    {
        Storage::fake('local');
        Cache::put(SafeCache::KEY_DASHBOARD, ['stale' => true], 60);

        $customer = $this->createUser('customer');

        $response = $this->actingAs($customer)->post(route('commission.store'), [
            'type' => 'normal',
            'style' => 'headshot',
            'service_type' => 'keychain',
            'usage_type' => 'commercial',
            'person_count' => 2,
            'background' => 'simple',
            'add_accessories' => true,
            'is_rush' => true,
            'delivery_contact' => '@carat_orders / carat@example.com',
            'preferred_deadline' => now()->addDays(5)->toDateString(),
            'description' => 'Dua karakter idol chibi style concert outfit dengan lightstick mini.',
            'agreed_to_terms' => true,
            'reference_images' => [
                UploadedFile::fake()->image('ref1.png', 400, 400),
                UploadedFile::fake()->image('ref2.jpg', 400, 400),
            ],
        ]);

        $response->assertRedirect(route('commission.index', ['tab' => 'history']));

        // Normal headshot (55,000 * 2 = 110,000) + simple bg (5,000) + accessories (5,000) = 120,000 + rush 50% (60,000) = 180,000
        $commission = Commission::where('user_id', $customer->id)->first();
        $this->assertNotNull($commission);
        $this->assertStringStartsWith('COM-', $commission->commission_number);
        $this->assertSame('normal', $commission->type);
        $this->assertSame('headshot', $commission->style);
        $this->assertSame('keychain', $commission->service_type);
        $this->assertSame('commercial', $commission->usage_type);
        $this->assertSame(2, $commission->person_count);
        $this->assertSame('simple', $commission->background);
        $this->assertTrue($commission->add_accessories);
        $this->assertTrue($commission->is_rush);
        $this->assertSame(55000, $commission->base_price);
        $this->assertSame(5000, $commission->background_fee);
        $this->assertSame(5000, $commission->accessories_fee);
        $this->assertSame(60000, $commission->rush_fee);
        $this->assertSame(180000, $commission->total_price);
        $this->assertSame(3, $commission->max_revisions);
        $this->assertSame('pending', $commission->status);
        $this->assertTrue($commission->agreed_to_terms);
        $this->assertCount(2, $commission->reference_images);

        foreach ($commission->reference_images as $index => $storedPath) {
            Storage::disk('local')->assertExists($storedPath);
            $this->get(route('commissions.assets.show', [$commission, 'reference', $index]))
                ->assertOk()
                ->assertStreamedContent(Storage::disk('local')->get($storedPath));
        }

        $this->assertNull(Cache::get(SafeCache::KEY_DASHBOARD));
    }

    public function test_commission_submission_requires_terms_agreement_and_authentication(): void
    {
        $payload = [
            'type' => 'chibi',
            'style' => 'half_body',
            'service_type' => 'kpop_fanart',
            'usage_type' => 'personal',
            'person_count' => 1,
            'background' => 'plain',
            'description' => 'Pose chibi pegang photocards dengan senyum ceria.',
            'delivery_contact' => 'user@example.com',
            'agreed_to_terms' => false,
        ];

        $this->post(route('commission.store'), $payload)->assertRedirect(route('login'));

        $customer = $this->createUser('customer');
        $this->actingAs($customer)
            ->post(route('commission.store'), $payload)
            ->assertSessionHasErrors('agreed_to_terms');

        $this->assertDatabaseCount('commissions', 0);
    }

    public function test_customer_sees_commissions_in_orders_and_can_cancel_or_request_revision_within_quota(): void
    {
        $owner = $this->createUser('customer', 'Owner Cust');
        $other = $this->createUser('customer', 'Other Cust');

        $pending = Commission::create([
            'user_id' => $owner->id,
            'commission_number' => 'COM-PEND01',
            'service_type' => 'carabiner',
            'usage_type' => 'personal',
            'type' => 'chibi',
            'style' => 'half_body',
            'person_count' => 1,
            'background' => 'plain',
            'description' => 'Carabiner custom member SVT.',
            'delivery_contact' => 'owner@example.com',
            'agreed_to_terms' => true,
            'base_price' => 70000,
            'total_price' => 70000,
            'max_revisions' => 3,
            'status' => 'pending',
        ]);

        $inProgress = Commission::create([
            'user_id' => $owner->id,
            'commission_number' => 'COM-PROG02',
            'service_type' => 'cahol',
            'usage_type' => 'personal',
            'type' => 'normal',
            'style' => 'full_body',
            'person_count' => 1,
            'background' => 'custom',
            'description' => 'Cahol frame pink pastel.',
            'delivery_contact' => 'owner@example.com',
            'agreed_to_terms' => true,
            'base_price' => 120000,
            'background_fee' => 20000,
            'total_price' => 140000,
            'revision_count' => 2,
            'max_revisions' => 3,
            'status' => 'in_progress',
        ]);

        $this->actingAs($owner)->get(route('orders.index'))
            ->assertStatus(200)
            ->assertInertia(fn ($page) => $page
                ->component('Customer/Orders')
                ->has('commissions', 2)
            );

        // Other customer cannot cancel owner's commission
        $this->actingAs($other)
            ->patch(route('commission.cancel', $pending))
            ->assertStatus(403);

        // Owner can cancel pending
        $this->actingAs($owner)
            ->patch(route('commission.cancel', $pending))
            ->assertRedirect();
        $this->assertSame('cancelled', $pending->fresh()->status);

        // Owner can request revision once (2 -> 3)
        $this->actingAs($owner)
            ->post(route('commission.revision', $inProgress), [
                'revision_notes' => 'Tolong ubah warna baju menjadi biru langit.',
            ])
            ->assertRedirect();

        $inProgress->refresh();
        $this->assertSame('revision', $inProgress->status);
        $this->assertSame(3, $inProgress->revision_count);
        $this->assertStringContainsString('Tolong ubah warna baju menjadi biru langit.', (string) $inProgress->revision_notes);

        // Admin moves back to in_progress; customer cannot exceed 3/3 max_revisions
        $inProgress->update(['status' => 'in_progress']);
        $this->actingAs($owner)
            ->post(route('commission.revision', $inProgress), [
                'revision_notes' => 'Revisi ke-4 seharusnya ditolak.',
            ])
            ->assertSessionHas('error');
        $this->assertSame(3, $inProgress->fresh()->revision_count);
    }

    public function test_admin_can_review_update_price_upload_results_and_non_admin_is_blocked(): void
    {
        Storage::fake('local');

        $customer = $this->createUser('customer', 'Budi Carat');
        $admin = $this->createUser('admin');

        $commission = Commission::create([
            'user_id' => $customer->id,
            'commission_number' => 'COM-ADM001',
            'service_type' => 'shopping_bag',
            'usage_type' => 'commercial',
            'type' => 'chibi',
            'style' => 'full_body',
            'person_count' => 3,
            'background' => 'custom',
            'is_rush' => true,
            'description' => 'Shopping bag desain tour jakarta 3 karakter.',
            'delivery_contact' => 'budi@example.com',
            'agreed_to_terms' => true,
            'base_price' => 85000,
            'background_fee' => 20000,
            'rush_fee' => 137500,
            'total_price' => 412500,
            'max_revisions' => 3,
            'status' => 'pending',
        ]);

        // Customer blocked from admin commission panel
        $this->actingAs($customer)->get(route('admin.commissions.index'))->assertRedirect(route('home'));
        $this->actingAs($customer)->getJson(route('admin.commissions.index'))->assertStatus(403);
        $this->actingAs($customer)->putJson(route('admin.commissions.update', $commission), [
            'status' => 'accepted',
            'total_price' => 500000,
        ])->assertStatus(403);

        // Admin views index & filtered status
        $this->actingAs($admin)->get(route('admin.commissions.index', ['status' => 'pending', 'search' => 'COM-ADM001']))
            ->assertStatus(200)
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Commissions')
                ->where('stats.pending', 1)
                ->has('commissions.data', 1)
            );

        // Admin approves commercial quote, sets deadline, notes, and uploads result preview
        $this->actingAs($admin)->put(route('admin.commissions.update', $commission), [
            'status' => 'completed',
            'total_price' => 650000,
            'deadline_at' => '2026-12-30',
            'revision_count' => 1,
            'max_revisions' => 3,
            'admin_notes' => 'Commercial fee disetujui Rp 650.000. Preview terlampir, link final dikirim ke email.',
            'result_images' => [
                UploadedFile::fake()->image('result_watermark.png', 800, 800),
            ],
        ])->assertRedirect();

        $commission->refresh();
        $this->assertSame('completed', $commission->status);
        $this->assertSame(650000, $commission->total_price);
        $this->assertSame(1, $commission->revision_count);
        $this->assertStringContainsString('Commercial fee disetujui', (string) $commission->admin_notes);
        $this->assertCount(1, $commission->result_images);
        $storedResult = $commission->result_images[0];
        Storage::disk('local')->assertExists($storedResult);

        // Admin can delete commission & local stored result file is removed
        $this->actingAs($admin)->delete(route('admin.commissions.destroy', $commission))->assertRedirect();
        $this->assertDatabaseMissing('commissions', ['id' => $commission->id]);
        Storage::disk('local')->assertMissing($storedResult);
    }
}
