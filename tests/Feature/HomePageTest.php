<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_accueil_affiche_uniquement_les_categories_avec_des_produits(): void
    {
        $this->seed();

        $response = $this->get('/')->assertOk();

        $categories = $response->viewData('categories');
        $this->assertNotEmpty($categories);
        $this->assertTrue($categories->every(fn ($c) => $c->products_count > 0));
    }
}
