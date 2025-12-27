<?php

namespace Database\Seeders;

use App\Models\Board;
use App\Models\Column;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BoardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'admin@example.com')->first();
        
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Test User',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        // Create 3 boards for the user
        Board::factory(3)->create(['user_id' => $user->id])->each(function ($board) {
            // Create 3 columns for each board
            $columns = Column::factory(3)->create(['board_id' => $board->id]);
            
            foreach ($columns as $index => $column) {
                // Update position
                $column->update(['position' => $index]);

                // Create 5 tasks for each column
                Task::factory(5)->create([
                    'column_id' => $column->id,
                ])->each(function ($task, $index) {
                    $task->update(['position' => $index]);
                });
            }
        });
    }
}
