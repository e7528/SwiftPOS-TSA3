<?php
namespace Database\Seeders;
use App\Models\Task;
use Illuminate\Database\Seeder;
class TaskSeeder extends Seeder
{
    public function run(): void
    {
        // All dates are relative to the application timezone at seed time.
        $today = today();
        $records = [
            [1, "Review yesterday's sales summary", 'completed', -1],
            [2, 'Reconcile the previous cash drawer', 'completed', -1],
            [3, 'Archive supplier receipts', 'pending', -1],
            [4, 'Open the SwiftPOS terminal', 'completed', 0],
            [5, 'Verify customer contact details', 'in_progress', 0],
            [6, 'Check low-stock products', 'pending', 0],
            [7, 'Prepare the daily sales report', 'pending', 0],
            [8, "Confirm tomorrow's staff schedule", 'pending', 1],
            [9, 'Prepare the supplier purchase list', 'pending', 1],
        ];
        foreach ($records as [$id, $title, $status, $dayOffset]) {
            Task::query()->updateOrCreate(['id' => $id], [
                'title' => $title, 'status' => $status,
                'task_date' => $today->copy()->addDays($dayOffset)->toDateString(),
            ]);
        }
    }
}
