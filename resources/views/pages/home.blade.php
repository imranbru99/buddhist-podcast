@extends('layouts.app')

@section('title', 'Dharmcast')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Buddhism</p>
        <h1>Dharmcast</h1>
        <p>Dharmcast queues a talk, the speaker, the tradition, and the minute you paused. The file itself stays with the publisher.</p>
        <p>8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha\'s awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Audio</a></div>
        <ul><li><strong>Talk</strong> — recorded on each audio row.</li><li><strong>Speaker</strong> — recorded on each audio row.</li><li><strong>Tradition</strong> — recorded on each audio row.</li><li><strong>Heard</strong> — recorded on each audio row.</li><li><strong>Minute</strong> — recorded on each audio row.</li><li><strong>Finished</strong> — recorded on each audio row.</li><li><strong>Takeaway</strong> — recorded on each audio row.</li></ul>
    </div>
</section>
@endsection
