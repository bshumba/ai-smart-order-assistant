
<?php

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Test 1: Display the products listing
it('displays the products listing', function () {
    Product::create([
        'name' => 'Beef',
        'description' => 'Fresh beef',
        'price' => 12.50,
        'stock_quantity' => 50,
        'unit' => 'kg',
        'is_active' => true,
    ]);

    $response = $this->get(route('products.index'));

    $response->assertOk()
        ->assertViewIs('products.index')
        ->assertSee('Beef');
});

// Test 2: Create a product
it('creates a product successfully', function () {
    $response = $this->post(route('products.store'), [
        'name' => 'Chicken',
        'description' => 'Fresh chicken',
        'price' => 10.50,
        'stock_quantity' => 30,
        'unit' => 'kg',
        'is_active' => true,
    ]);

    $response->assertRedirect(route('products.index'));

    $this->assertDatabaseHas('products', [
        'name' => 'Chicken',
        'price' => 10.50,
        'stock_quantity' => 30,
    ]);
});

// Test 3: Validate product creation
it('requires a product name', function () {
    $response = $this->post(route('products.store'), [
        'price' => 10.50,
        'stock_quantity' => 30,
        'unit' => 'kg',
        'is_active' => true,
    ]);

    $response->assertSessionHasErrors('name');

    $this->assertDatabaseCount('products', 0);
});

// Test 4: Update an existing product
it('updates a product successfully', function () {
    $product = Product::create([
        'name' => 'Beef',
        'description' => 'Fresh beef',
        'price' => 12.50,
        'stock_quantity' => 50,
        'unit' => 'kg',
        'is_active' => true,
    ]);

    $response = $this->put(
        route('products.update', $product),
        [
            'name' => 'Premium Beef',
            'description' => 'Premium fresh beef',
            'price' => 15.00,
            'stock_quantity' => 40,
            'unit' => 'kg',
            'is_active' => true,
        ]
    );

    $response->assertRedirect(route('products.index'));

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Premium Beef',
        'price' => 15.00,
    ]);
});

// Test 5: Deactivate a product
it('deactivates a product successfully', function () {
    $product = Product::create([
        'name' => 'Beef',
        'description' => 'Fresh beef',
        'price' => 12.50,
        'stock_quantity' => 50,
        'unit' => 'kg',
        'is_active' => true,
    ]);

    $response = $this->delete(
        route('products.destroy', $product)
    );

    $response->assertRedirect(route('products.index'));

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'is_active' => false,
    ]);
});
