<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CompleteTaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_complete_task()
    {
        $task = Task::factory()->create([
            'is_completed' => false
        ]);

        $response = $this->patch("/tasks/{$task->id}/complete");

        $response->assertStatus(302);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'is_completed' => true
        ]);
    }
}
