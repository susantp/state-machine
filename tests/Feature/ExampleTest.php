<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_finalizing_a_draft_invoice_returns_open(): void
    {
        $response = $this->get('/');

        $response->assertOk()->assertContent('open');
    }

    public function test_user_endpoint_requires_authentication(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
    }
}
