<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertViewIs('products.index');
    }

    public function test_product_can_be_created_with_an_image_url(): void
    {
        $response = $this->post(route('products.store'), [
            'name' => 'Router',
            'price' => '1500.00',
            'desc' => 'Wireless router',
            'image' => 'https://example.com/router.jpg',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Router',
            'image' => 'https://example.com/router.jpg',
        ]);
    }

    public function test_product_image_must_be_a_valid_url(): void
    {
        $response = $this->from(route('products.create'))->post(route('products.store'), [
            'name' => 'Router',
            'price' => '1500.00',
            'image' => 'not-a-url',
        ]);

        $response->assertRedirect(route('products.create'));
        $response->assertSessionHasErrors('image');
        $this->assertDatabaseCount('products', 0);
    }
}
