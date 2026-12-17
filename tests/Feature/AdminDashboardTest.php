<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin(): void
    {
        $this->get(route('admin.index'))->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_access_admin(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.index'))->assertForbidden();
    }

    public function test_admin_can_view_and_filter_inventory(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $type = ProductType::forceCreate(['type' => 'Book']);
        Product::create(['title' => 'Unique Atlas', 'name' => 'Author', 'price' => 10, 'product_type_id' => $type->id]);
        $this->actingAs($admin)->get(route('admin.index'))->assertOk()->assertSee('Unique Atlas');
        $this->get(route('admin.index', ['search' => 'absent']))->assertOk()->assertDontSee('Unique Atlas');
        $this->get(route('admin.index', ['category' => 'Music']))->assertOk()->assertDontSee('Unique Atlas');
    }

    public function test_unverified_admin_cannot_access_admin(): void
    {
        $admin = User::factory()->unverified()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin)->get(route('admin.index'))->assertRedirect(route('verification.notice'));
    }
}
