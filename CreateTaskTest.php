<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Task;

class CreateTaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_task()
    {
        $response = $this->post('/tasks', [
            'title' => 'Belajar Laravel',
            'description' => 'Belajar TDD Laravel',
            'due_date' => '2026-05-20'
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Belajar Laravel'
        ]);
    }
}
