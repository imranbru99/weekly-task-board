@extends('layouts.app')

@section('title', 'Weekboard')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Chattogram</p>
        <h1>Weekboard</h1>
        <p>Weekboard is a card on a weekday column, with a lane for now, next, or done.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Board</a>
        </div>
        <ul><li><strong>Card</strong> — stored on each Weekly Task Board record.</li><li><strong>Weekday</strong> — stored on each Weekly Task Board record.</li><li><strong>Lane</strong> — stored on each Weekly Task Board record.</li><li><strong>Note</strong> — stored on each Weekly Task Board record.</li></ul>
    </div>
</section>
@endsection
