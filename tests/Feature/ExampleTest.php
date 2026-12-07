<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_displays_the_public_storefront(): void
    {
        $this->get('/')->assertOk()->assertSee('Nikmati Mie Siko');
    }
}
