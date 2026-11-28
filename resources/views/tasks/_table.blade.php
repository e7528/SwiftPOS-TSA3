<section class="card table-card" aria-labelledby="tasks-heading">
    <div class="section-head"><h2 id="tasks-heading">{{ $heading }}</h2><span class="count">{{ $tasks->count() }} {{ $tasks->count() === 1 ? 'task' : 'tasks' }}</span></div>
    <div class="table-wrap"><table aria-label="{{ $heading }}"><thead><tr><th scope="col">Task ID</th><th scope="col">Task</th><th scope="col">Scheduled date</th><th scope="col">Status</th></tr></thead><tbody>
    @forelse($tasks as $task)
        <tr><td class="mono">#{{ str_pad((string) $task->id, 3, '0', STR_PAD_LEFT) }}</td><td class="task-title">{{ $task->title }}</td><td @class(['date-today' => $task->task_date->isToday()])><time datetime="{{ $task->task_date->toDateString() }}">{{ $task->task_date->format('M j, Y') }}</time>@if($task->task_date->isToday()) <span class="badge in_progress">Today</span>@endif</td><td><span @class(['badge', 'pending' => $task->status === 'pending', 'in_progress' => $task->status === 'in_progress', 'completed' => $task->status === 'completed'])>{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span></td></tr>
    @empty
        <tr><td class="empty" colspan="4">{{ $emptyMessage }}</td></tr>
    @endforelse
    </tbody></table></div>
    <div class="table-note">{{ $note }}</div>
</section>
