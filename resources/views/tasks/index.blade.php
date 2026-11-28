@extends('layouts.app')
@section('title', 'Full Task List')
@section('content')
<div class="page-heading"><div><p class="eyebrow">The complete picture</p><h1>Full Task List</h1><p class="subtle">Every scheduled task, ordered from the earliest date to the latest.</p></div><a class="button secondary" href="{{ route('home') }}">View today's tasks</a></div>
@include('tasks._table', ['heading' => 'All tasks', 'emptyMessage' => 'No tasks have been added yet.', 'note' => 'All records · Earliest scheduled date first'])
@endsection
