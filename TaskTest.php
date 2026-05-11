<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_tasks()
    {
        Task::factory()->count(3)->create();

        $response = $this->get('/tasks');

        $response->assertStatus(200);
    }
}
