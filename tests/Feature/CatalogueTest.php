<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeding_preserves_edits_and_cover_files_exist(): void
    {
        $this->seed();
        $this->assertDatabaseCount('products', 24);
        foreach (Product::all() as $product) {
            $this->assertFileExists(public_path($product->image));
        }
        $product = Product::firstOrFail();
        $product->update(['price' => 98, 'image' => 'product_images/custom.jpg']);
        $this->seed();
        $this->assertDatabaseCount('products', 24);
        $this->assertDatabaseCount('product_types', 3);
        $this->assertSame(98, $product->fresh()->price);
        $this->assertSame('product_images/custom.jpg', $product->fresh()->image);
    }

    public function test_browsing_search_and_pagination_leave_the_catalogue_intact(): void
    {
        $this->seed();
        $this->get('/')->assertOk()->assertSee('24 titles')->assertDontSee('Reset')
            ->assertSee('The Atlas of Quiet Places')->assertDontSee('Afterhours');
        $this->get('/?page=2')->assertOk()->assertSee('Afterhours')->assertDontSee('Neon Frontier');
        $this->get('/?filter=game&search=Signal')->assertOk()->assertSee('1 title')
            ->assertSee('Lost Signal')->assertDontSee('Soft Signal');
        $this->get('/?search=Velvet')->assertOk()->assertSee('Afterhours');
        $this->get('/?filter=price_desc')->assertOk()->assertSeeInOrder(['Skyward Colony', 'Neon Frontier'])
            ->assertSee('filter=price_desc&amp;page=2', false);
        $this->get('/?filter=price_asc')->assertOk()->assertSeeInOrder(['After the Rain', 'The Last Lighthouse']);
        $this->get('/?search=absent')->assertSee('No matching titles');
        $this->assertDatabaseCount('products', 24);
    }

    public function test_catalogue_and_inventory_search_literal_characters(): void
    {
        $this->seed();
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);
        Product::firstOrFail()->update(['title' => '0%_off!']);
        foreach (['home', 'admin.index'] as $route) {
            foreach (['0', '%', '_', '!'] as $term) {
                $this->get(route($route, ['search' => $term]))->assertOk()
                    ->assertSee('0%_off!')->assertDontSee('The Last Lighthouse');
            }
        }
    }

    public function test_unverified_staff_do_not_see_management_actions(): void
    {
        $this->seed();
        $admin = User::factory()->unverified()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/')->assertOk()->assertDontSee('Manage')->assertDontSee('Edit product');
        $this->get(route('product.show', Product::firstOrFail()))->assertOk()->assertDontSee('Delete product');
    }

    public function test_admin_can_replace_a_cover_then_delete_the_new_upload(): void
    {
        Storage::fake('public');
        $this->seed();
        $product = Product::firstOrFail();
        $original = public_path($product->image);
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $previous = null;
        foreach (['one.png', 'two.png'] as $name) {
            $data = $product->only('title', 'name', 'price', 'product_type_id');
            $data['image'] = UploadedFile::fake()->createWithContent($name, base64_decode(
                'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/a9sAAAAASUVORK5CYII='
            ));
            $this->put(route('product.update', $product), $data)->assertSessionHasNoErrors()
                ->assertSessionHas('catalogue_status', 'Product updated.');
            if ($previous) {
                Storage::disk('public')->assertMissing($previous);
            }
            $previous = $product->fresh()->image;
            Storage::disk('public')->assertExists($previous);
        }
        $this->delete(route('product.destroy', $product))->assertRedirect(route('home'));
        Storage::disk('public')->assertMissing($previous);
        $this->assertFileExists($original);
    }

    public function test_reset_requests_return_the_same_message_for_known_and_unknown_emails(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        foreach ([$user->email, 'unknown@example.test', $user->email] as $address) {
            $this->from('/forgot-password')->post('/forgot-password', ['email' => $address])
                ->assertRedirect('/forgot-password')->assertSessionHasNoErrors()
                ->assertSessionHas('status', 'If an account matches that email, check your inbox for a reset link.');
        }
        Notification::assertSentToTimes($user, ResetPassword::class, 1);
    }

    public function test_profile_response_is_private_and_not_stored(): void
    {
        $response = $this->actingAs(User::factory()->create())->get('/profile')->assertOk();
        $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        $this->assertTrue($response->headers->hasCacheControlDirective('private'));
        $this->assertStringContainsString("form-action 'self'", $response->headers->get('Content-Security-Policy'));
    }
}
