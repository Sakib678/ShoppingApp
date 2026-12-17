<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();
        return $user;
    }

    private function payload(): array
    {
        $type = ProductType::forceCreate(['type' => 'Book']);
        return ['title' => 'Example', 'name' => 'Author', 'price' => 10, 'product_type_id' => $type->id];
    }

    public function test_regular_user_cannot_mutate_products(): void
    {
        $data = $this->payload();
        $product = Product::create($data);
        $this->actingAs(User::factory()->create());
        $this->post(route('product.store'), $data)->assertForbidden();
        $this->put(route('product.update', $product->id), $data)->assertForbidden();
        $this->delete(route('product.destroy', $product->id))->assertForbidden();
        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_admin_cannot_create_invalid_product_or_upload_non_image(): void
    {
        Storage::fake('public');
        $data = $this->payload();
        $this->actingAs($this->admin())->postJson(route('product.store'), array_merge($data, [
            'price' => -1, 'product_type_id' => 999999,
            'image' => UploadedFile::fake()->create('test.txt', 1, 'text/plain'),
        ]))->assertUnprocessable()->assertJsonValidationErrors(['price', 'product_type_id', 'image']);
        $this->assertDatabaseCount('products', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_admin_can_create_update_and_delete_valid_product(): void
    {
        Storage::fake('public');
        $data = $this->payload();
        $this->actingAs($this->admin())->post(route('product.store'), $data)->assertRedirect(route('home'));
        $product = Product::firstOrFail();
        $this->put(route('product.update', $product->id), array_merge($data, ['price' => 20]))->assertRedirect(route('home'));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'price' => 20]);
        $this->delete(route('product.destroy', $product->id))->assertRedirect(route('home'));
        $this->assertDatabaseCount('products', 0);
    }

    public function test_unverified_admin_cannot_manage_products(): void
    {
        $data = $this->payload();
        $product = Product::create($data);
        $admin = $this->admin();
        $admin->forceFill(['email_verified_at' => null])->save();
        $this->actingAs($admin);
        $this->get(route('product.create'))->assertRedirect(route('verification.notice'));
        $this->get(route('product.edit', $product->id))->assertRedirect(route('verification.notice'));
        $this->post(route('product.store'), $data)->assertRedirect(route('verification.notice'));
        $this->put(route('product.update', $product->id), array_merge($data, ['price' => 99]))->assertRedirect(route('verification.notice'));
        $this->delete(route('product.destroy', $product->id))->assertRedirect(route('verification.notice'));
        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'price' => 10]);
    }

    public function test_guest_cannot_manage_products(): void
    {
        $data = $this->payload();
        $product = Product::create($data);
        $this->get(route('product.create'))->assertRedirect(route('login'));
        $this->get(route('product.edit', $product->id))->assertRedirect(route('login'));
        $this->post(route('product.store'), $data)->assertRedirect(route('login'));
        $this->put(route('product.update', $product->id), array_merge($data, ['price' => 99]))->assertRedirect(route('login'));
        $this->delete(route('product.destroy', $product->id))->assertRedirect(route('login'));
        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'price' => 10]);
    }

    public function test_missing_product_returns_not_found(): void
    {
        $this->get(route('product.show', 999999))->assertNotFound();
    }

    public function test_admin_flag_is_not_mass_assignable(): void
    {
        $this->assertFalse((new User)->isFillable('is_admin'));
        $this->assertFalse((new Product)->isFillable('is_admin'));
    }
}

