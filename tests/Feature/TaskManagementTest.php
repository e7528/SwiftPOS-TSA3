<?php
namespace Tests\Feature;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class TaskManagementTest extends TestCase
{
    use RefreshDatabase;
    protected function setUp(): void
    {
        parent::setUp();
        // This instant is still the previous UTC date; use the configured local date.
        $this->travelTo(Carbon::create(2026, 11, 29, 0, 15, 0, 'Asia/Manila'));
    }
    public function test_seeder_creates_nine_tasks_on_three_dates_and_exactly_one_user(): void
    {
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('tasks', 9);
        $this->assertDatabaseCount('users', 1);
        $this->assertSame(3, Task::query()->distinct()->count('task_date'));
        $this->assertSame(4, Task::query()->forToday()->count());
        $this->assertDatabaseHas('tasks', ['task_date' => '2026-11-29']);
    }
    public function test_welcome_only_displays_tasks_for_the_current_application_date(): void
    {
        $this->seed();
        $response = $this->get('/')->assertOk()->assertViewHas('tasks', fn ($tasks) => $tasks->count() === 4 && $tasks->every(fn ($task) => $task->task_date->toDateString() === '2026-11-29'));
        $response->assertSee('Open the SwiftPOS terminal')->assertDontSee('Archive supplier receipts')->assertDontSee('Prepare the supplier purchase list');
    }
    public function test_full_list_displays_every_task_in_date_order(): void
    {
        $this->seed();
        $response = $this->get('/tasks')->assertOk();
        $tasks = $response->viewData('tasks');
        $this->assertCount(9, $tasks);
        $dates = $tasks->pluck('task_date')->map(fn ($date) => $date->toDateString())->all();
        $sorted = $dates; sort($sorted);
        $this->assertSame($sorted, $dates);
        foreach ($tasks as $task) { $response->assertSee($task->title); }
    }
    public function test_welcome_recalculates_today_when_the_date_changes(): void
    {
        $this->seed();
        $this->travelTo(Carbon::create(2026, 11, 30, 0, 1, 0, 'Asia/Manila'));
        $this->get('/')->assertOk()->assertViewHas('tasks', fn ($tasks) => $tasks->count() === 2)->assertSee('Prepare the supplier purchase list')->assertDontSee('Open the SwiftPOS terminal');
    }
    public function test_profile_about_and_navigation_are_present(): void
    {
        $this->seed();
        $profile = User::query()->sole();
        $this->get('/profile')->assertOk()->assertSee($profile->full_name)->assertSee($profile->username)->assertSee($profile->email);
        $this->get('/about')->assertOk()->assertSee(config('app.developer'));
        foreach (['/', '/tasks', '/profile', '/about'] as $url) {
            $response = $this->get($url)->assertOk();
            foreach (['home', 'tasks.index', 'profile', 'about'] as $route) {
                $response->assertSee(route($route), false);
            }
        }
    }
    public function test_empty_tasks_and_profile_have_useful_empty_states(): void
    {
        $this->get('/')->assertOk()->assertSee('No tasks are scheduled for today.');
        $this->get('/tasks')->assertOk()->assertSee('No tasks have been added yet.');
        $this->get('/profile')->assertOk()->assertSee('No profile available');
    }
    public function test_task_status_defaults_to_pending_and_title_is_escaped(): void
    {
        $task = Task::query()->create(['title' => '<script>alert(1)</script>', 'task_date' => today()->toDateString()])->refresh();
        $this->assertSame('pending', $task->status);
        $this->get('/')->assertOk()->assertSee('<script>alert(1)</script>')->assertDontSee('<script>alert(1)</script>', false);
    }
    public function test_database_rejects_duplicate_usernames(): void
    {
        $this->seed();
        $this->expectException(QueryException::class);
        User::query()->create(['username' => 'admin_reign', 'full_name' => 'Duplicate', 'email' => 'duplicate@example.com']);
    }
}
