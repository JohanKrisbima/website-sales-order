<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_redirects_root_to_sales_orders(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/sales-orders');
    }
}
