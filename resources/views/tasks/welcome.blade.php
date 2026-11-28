@extends('layouts.app')
@section('title', 'Tasks for Today')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Your daily workspace</p><h1>Tasks for Today</h1><p class="subtle">Welcome back. Here's what needs your attention at SwiftPOS today.</p></div><span class="pill">{{ today()->format('l, M j, Y') }}</span></div>
<div class="stats">
    <section class="stat"><div class="stat-label">Today's tasks</div><div class="stat-number">{{ $tasks->count() }}</div><div class="stat-foot blue">Scheduled for today</div></section>
    <section class="stat"><div class="stat-label">Pending</div><div class="stat-number">{{ $tasks->where('status', 'pending')->count() }}</div><div class="stat-foot">Ready to get started</div></section>
    <section class="stat"><div class="stat-label">In progress</div><div class="stat-number">{{ $tasks->where('status', 'in_progress')->count() }}</div><div class="stat-foot blue">Currently underway</div></section>
    <section class="stat"><div class="stat-label">Completed</div><div class="stat-number">{{ $tasks->where('status', 'completed')->count() }}</div><div class="stat-foot good">Finished today</div></section>
</div>
@include('tasks._table', ['heading' => "Today's schedule", 'emptyMessage' => 'No tasks are scheduled for today.', 'note' => 'Showing tasks scheduled for '.today()->format('F j, Y').'.'])
<div class="callout">Plan ahead or review earlier work in your full task list. <a href="{{ route('tasks.index') }}">View all tasks &rarr;</a></div>
@endsection
