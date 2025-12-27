<?php

namespace Tests\Feature;

use App\Models\Board;
use App\Models\Column;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_tasks_can_have_priority_and_due_date()
    {
        $user = User::factory()->create();
        $board = Board::factory()->create(['user_id' => $user->id]);
        $column = Column::factory()->create(['board_id' => $board->id]);
        $task = Task::factory()->create([
            'column_id' => $column->id,
            'priority' => 'medium',
            'due_date' => now()->addDays(2)->format('Y-m-d'),
        ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'priority' => 'medium',
            'due_date' => now()->addDays(2)->format('Y-m-d'),
        ]);
    }

    public function test_user_can_update_task_details()
    {
        $user = User::factory()->create();
        $board = Board::factory()->create(['user_id' => $user->id]);
        $column = Column::factory()->create(['board_id' => $board->id]);
        $task = Task::factory()->create([
            'column_id' => $column->id,
            'content' => 'Old Content',
            'priority' => 'low',
        ]);

        $response = $this->actingAs($user)
            ->put(route('tasks.update', $task), [
                'content' => 'New Content',
                'description' => 'New Description',
                'priority' => 'high',
                'due_date' => '2025-12-31',
            ]);

        $response->assertRedirect();
        
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'content' => 'New Content',
            'description' => 'New Description',
            'priority' => 'high',
            'due_date' => '2025-12-31',
        ]);
    }

    public function test_user_cannot_update_task_on_others_board()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $board = Board::factory()->create(['user_id' => $otherUser->id]);
        $column = Column::factory()->create(['board_id' => $board->id]);
        $task = Task::factory()->create(['column_id' => $column->id]);

        $response = $this->actingAs($user)
            ->put(route('tasks.update', $task), [
                'content' => 'New Content',
                'priority' => 'high',
            ]);

        $response->assertForbidden();
    }
}
