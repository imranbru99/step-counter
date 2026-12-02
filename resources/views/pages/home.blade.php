@extends('layouts.app')

@section('title', 'Steplog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Auckland</p>
        <h1>Steplog</h1>
        <p>Steplog stores the step count for a date, the source of the count, and the goal.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Steps</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Step Counter record.</li><li><strong>Steps</strong> — stored on each Step Counter record.</li><li><strong>Source</strong> — stored on each Step Counter record.</li><li><strong>Goal</strong> — stored on each Step Counter record.</li></ul>
    </div>
</section>
@endsection
