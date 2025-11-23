<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;


use App\Models\Client;

class ClientTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_clients_list()
    {
        $response = $this->get(route('clients.index'));
        $response->assertStatus(200);
    }

    public function test_can_create_client()
    {
        $data = [
            'name' => 'Test Client',
            'email' => 'test@example.com',
            'scheduled_date' => '2025-12-01',
        ];

        $response = $this->post(route('clients.store'), $data);

        $response->assertRedirect(route('clients.index'));
        $this->assertDatabaseHas('clients', $data);
    }

    public function test_can_update_client()
    {
        $client = Client::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'scheduled_date' => '2025-12-01',
        ]);

        $data = [
            'name' => 'New Name',
            'email' => 'new@example.com',
            'scheduled_date' => '2025-12-02',
        ];

        $response = $this->put(route('clients.update', $client), $data);

        $response->assertRedirect(route('clients.index'));
        $this->assertDatabaseHas('clients', $data);
    }

    public function test_can_delete_client()
    {
        $client = Client::factory()->create();

        $response = $this->delete(route('clients.destroy', $client));

        $response->assertRedirect(route('clients.index'));
        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
    }
}
