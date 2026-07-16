<?php

namespace Tests\Feature;

use App\Models\Kurir; 
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KurirTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_kurir()
    {
        $payload = [
            'nama' => 'Budi Agung',
            'handphone' => '08123456789',
            'level' => 3
        ];

        $response = $this->postJson('/api/kurirs', $payload);

        $response->assertStatus(201);
        $this->assertDatabaseHas('kurirs', ['nama' => 'Budi Agung', 'handphone' => '08123456789']);
    }

    public function test_update_kurir()
    {
        $kurir = Kurir::factory()->create(['level' => 1]);

        $response = $this->putJson("/api/kurirs/{$kurir->id}", [
            'nama' => 'Budi Update',
            'handphone' => '08111111',
            'level' => 5
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('kurirs', ['nama' => 'Budi Update', 'level' => 5]);
    }

    public function test_delete_kurir()
    {
        $kurir = Kurir::factory()->create();

        $response = $this->deleteJson("/api/kurirs/{$kurir->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('kurirs', ['id' => $kurir->id]);
    }

    public function test_search_multiple_keywords()
    {
        Kurir::factory()->create(['nama' => 'Budi Santoso']);
        Kurir::factory()->create(['nama' => 'Budiono Hadi Agung']);
        Kurir::factory()->create(['nama' => 'Agung Setiawan']);

        $response = $this->getJson('/api/kurirs?search=budi+agung');

        $response->assertStatus(200);
        
        $response->assertJsonFragment(['nama' => 'Budiono Hadi Agung']);
        $response->assertJsonMissing(['nama' => 'Budi Santoso']);
        $response->assertJsonMissing(['nama' => 'Agung Setiawan']);
    }
}