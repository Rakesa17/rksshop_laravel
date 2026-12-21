<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_products_pages(): void
    {
        $this->get(route('products.index'))->assertRedirect(route('login'));
        $this->get(route('products.create'))->assertRedirect(route('login'));
    }

    public function test_user_can_register_logout_and_login(): void
    {
        $registerResponse = $this->post(route('register.store'), [
            'name' => 'Raka Pratama',
            'email' => 'raka@rksshop.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $registerResponse->assertRedirect(route('products.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'raka@rksshop.test']);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $loginResponse = $this->post(route('login.attempt'), [
            'email' => 'raka@rksshop.test',
            'password' => 'rahasia123',
        ]);

        $loginResponse->assertRedirect(route('products.index'));
        $this->assertAuthenticated();
    }

    public function test_authenticated_user_can_create_search_update_and_delete_product_with_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $this->actingAs($user);

        $photo = UploadedFile::fake()->image('kemeja.jpg', 600, 600);

        $storeResponse = $this->post(route('products.store'), [
            'nama' => 'Kemeja Linen Putih',
            'harga' => 150000,
            'deskripsi' => 'Bahan adem dan nyaman.',
            'foto' => $photo,
        ]);

        $storeResponse->assertRedirect(route('products.index'));
        $storeResponse->assertSessionHas('success');

        $product = Product::firstOrFail();
        $this->assertSame('Kemeja Linen Putih', $product->nama);
        $this->assertSame('Rp 150.000', $product->formatted_harga);
        $this->assertNotNull($product->foto);
        Storage::disk('public')->assertExists($product->foto);

        $oldPhoto = $product->foto;

        // Index, Search, Show, Create & Edit views
        $this->get(route('products.index', ['search' => 'Linen']))
            ->assertOk()
            ->assertSee('Kemeja Linen Putih')
            ->assertSeeInOrder(['Rp', '150.000']);

        $this->get(route('products.index', ['search' => 'TidakAda']))
            ->assertOk()
            ->assertSee('Produk tidak ditemukan');

        $this->get(route('products.create'))->assertOk()->assertSee('Tambah Produk');
        $this->get(route('products.show', $product))->assertOk()->assertSee('Kemeja Linen Putih');
        $this->get(route('products.edit', $product))->assertOk()->assertSee('Edit Produk');

        // Update with new photo replaces old photo
        $newPhoto = UploadedFile::fake()->image('kemeja-baru.png', 600, 600);

        $updateResponse = $this->put(route('products.update', $product), [
            'nama' => 'Kemeja Linen Premium',
            'harga' => 225000,
            'deskripsi' => 'Versi terbaru.',
            'foto' => $newPhoto,
        ]);

        $updateResponse->assertRedirect(route('products.index'));
        $product->refresh();

        $this->assertSame('Kemeja Linen Premium', $product->nama);
        $this->assertSame(225000, $product->harga);
        $this->assertNotSame($oldPhoto, $product->foto);
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertExists($product->foto);

        $currentPhoto = $product->foto;

        // Destroy removes DB record and photo file
        $deleteResponse = $this->delete(route('products.destroy', $product));
        $deleteResponse->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($currentPhoto);
    }

    public function test_product_validation_returns_indonesian_messages(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $invalidFile = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

        $response = $this->from(route('products.create'))->post(route('products.store'), [
            'nama' => '',
            'harga' => -10,
            'foto' => $invalidFile,
        ]);

        $response->assertRedirect(route('products.create'));
        $response->assertSessionHasErrors(['nama', 'harga', 'foto']);
    }

    public function test_product_update_without_new_photo_keeps_existing_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $this->actingAs($user);

        $photo = UploadedFile::fake()->image('tas.webp', 500, 500);
        $path = $photo->store('products', 'public');

        $product = Product::create([
            'nama' => 'Tas Kanvas',
            'harga' => 199000,
            'deskripsi' => 'Kuat dan ringkas.',
            'foto' => $path,
        ]);

        $this->put(route('products.update', $product), [
            'nama' => 'Tas Kanvas Besar',
            'harga' => 249000,
            'deskripsi' => 'Muat laptop 15 inci.',
        ])->assertRedirect(route('products.index'));

        $product->refresh();
        $this->assertSame($path, $product->foto);
        Storage::disk('public')->assertExists($path);
    }
}
