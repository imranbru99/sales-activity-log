@extends('layouts.app')

@section('title', 'Activityline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Auckland</p>
        <h1>Activityline</h1>
        <p>Activityline logs a call, a visit, or a note against an account on a date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Activity</a>
        </div>
        <ul><li><strong>Account</strong> — stored on each Sales Activity Log record.</li><li><strong>Kind</strong> — stored on each Sales Activity Log record.</li><li><strong>Date</strong> — stored on each Sales Activity Log record.</li><li><strong>Summary</strong> — stored on each Sales Activity Log record.</li></ul>
    </div>
</section>
@endsection
