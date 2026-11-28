@extends('layouts.app')
@section('title', 'About the System')
@section('content')
<div class="page-heading"><div><p class="eyebrow">About this project</p><h1>Tasks for Today Management System</h1><p class="subtle">A focused daily planner with the familiar SwiftPOS design.</p></div><span class="pill">TSA3 · IT0049</span></div>
<div class="grid">
    <section class="card"><h2>Designed around your day</h2><p class="subtle">This application keeps today's tasks in view while preserving a complete list of past and upcoming work. A single user profile identifies the workspace owner.</p><h3>Built with Laravel</h3><p class="subtle">Migrations define the tasks and users tables. Seeders create sample data, Eloquent models retrieve it, and Blade templates present the welcome page, task list, profile, and this About page.</p><p class="subtle">The Welcome page filters by the current application date. The Task List shows every record in ascending date order.</p></section>
    <aside class="card"><h2>Meet the developer</h2><dl class="detail-list"><div><dt>Developer</dt><dd>{{ config('app.developer') }}</dd></div><div><dt>Original project credit</dt><dd>A.C. Tan</dd></div><div><dt>Design foundation</dt><dd>SwiftPOS</dd></div><div><dt>Assessment</dt><dd>Technical Summative 3</dd></div><div><dt>Course</dt><dd>Web System Technologies</dd></div><div><dt>Framework</dt><dd>Laravel</dd></div></dl></aside>
</div>
@endsection
