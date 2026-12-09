<?php

namespace Tests\Feature;

use Tests\TestCase;

class PingTest extends TestCase
{
    public function test_endpoint_ping_mengembalikan_json_api_berjalan(): void
    {
        $response = $this->getJson('/api/ping');

        $response->assertOk()->assertExactJson(['message' => 'API is Running!']);
    }

    public function test_endpoint_terproteksi_menolak_request_tanpa_token(): void
    {
        $this->getJson('/api/cart')->assertUnauthorized();
    }

    public function test_endpoint_menu_tidak_dikenal_mengembalikan_404_json(): void
    {
        $this->getJson('/api/endpoint-yang-tidak-ada')->assertNotFound();
    }
}
