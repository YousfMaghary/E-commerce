<?php

namespace Tests\Feature;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Models\Admin\Category;
use App\Models\Admin\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentAdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_non_admin_user_cannot_access_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_access_dashboard_and_resources(): void
    {
        $category = Category::create(['name' => 'Electronics']);
        Product::create([
            'name' => 'Wireless Headphones',
            'category_id' => $category->id,
            'quantity' => 10,
            'price' => 79.99,
            'description' => 'Demo product',
        ]);

        $this->actingAs($this->admin())
            ->get('/admin')->assertOk()
            ->assertSee('Products');

        $this->actingAs($this->admin())
            ->get('/admin/products')->assertOk()
            ->assertSee('Wireless Headphones');

        $this->actingAs($this->admin())
            ->get('/admin/categories')->assertOk()
            ->assertSee('Electronics');

        $this->actingAs($this->admin())
            ->get('/admin/users')->assertOk();
    }

    public function test_admin_can_create_update_and_delete_a_product_via_filament(): void
    {
        $this->actingAs($this->admin());
        $category = Category::create(['name' => 'Sports']);

        // Create through the Filament form.
        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => 'Yoga Mat Pro',
                'category_id' => $category->id,
                'quantity' => 20,
                'price' => 34.99,
                'description' => 'Non-slip yoga mat',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $product = Product::where('name', 'Yoga Mat Pro')->first();
        $this->assertNotNull($product);
        $this->assertSame(20, $product->quantity);

        // View through the resource page.
        $this->get("/admin/products/{$product->id}")
            ->assertOk()
            ->assertSee('Yoga Mat Pro');

        // Update through the Filament edit form.
        Livewire::test(EditProduct::class, ['record' => $product->id])
            ->fillForm([
                'name' => 'Yoga Mat Pro Max',
                'category_id' => $category->id,
                'quantity' => 5,
                'price' => 44.99,
                'description' => 'Updated description',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $product->refresh();
        $this->assertSame('Yoga Mat Pro Max', $product->name);
        $this->assertSame(5, $product->quantity);

        // Delete.
        $product->delete();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_category_crud_and_relationship(): void
    {
        $category = Category::create(['name' => 'Clothing']);
        $product = $category->products()->create([
            'name' => 'Cotton T-Shirt',
            'quantity' => 50,
            'price' => 19.99,
        ]);

        $this->assertSame('Clothing', $product->category->name);

        $category->update(['name' => 'Fashion']);
        $this->assertSame('Fashion', $product->fresh()->category->name);

        $product->delete();
        $category->delete();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
