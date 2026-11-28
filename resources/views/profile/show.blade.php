@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Your workspace identity</p><h1>My Profile</h1><p class="subtle">The account behind this Tasks for Today workspace.</p></div><a class="button secondary" href="{{ route('home') }}">Back to today's tasks</a></div>
<div class="grid">
<section class="card">
    @if($user)
        <div class="profile-head"><span class="avatar" aria-hidden="true">{{ mb_substr($user->full_name, 0, 1) }}</span><div><h2>{{ $user->full_name }}</h2><span class="subtle">SwiftPOS workspace owner</span></div></div>
        <dl class="detail-list"><div><dt>User ID</dt><dd>#{{ $user->id }}</dd></div><div><dt>Full name</dt><dd>{{ $user->full_name }}</dd></div><div><dt>Username</dt><dd>{{ $user->username }}</dd></div><div><dt>Email address</dt><dd>{{ $user->email }}</dd></div></dl>
    @else
        <h2>No profile available</h2><p class="subtle">A workspace profile has not been set up yet.</p>
    @endif
</section>
<aside class="card"><h2>Make time for what matters</h2><p class="subtle">Keep your day's work in focus with one shared task list. Check today's schedule for immediate priorities, or browse all tasks to see what's coming next.</p><a class="button" href="{{ route('tasks.index') }}">Browse task list &rarr;</a></aside>
</div>
@endsection
