@extends('layouts.app')

@section('title', 'Envelope')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Montreal</p>
        <h1>Envelope</h1>
        <p>Envelope names a spending category, its monthly cap, and whether it rolls leftover forward.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Envelopes</a>
        </div>
        <ul><li><strong>Category</strong> — stored on each Budget Categories record.</li><li><strong>Monthly cap</strong> — stored on each Budget Categories record.</li><li><strong>Rolls forward</strong> — stored on each Budget Categories record.</li><li><strong>Note</strong> — stored on each Budget Categories record.</li></ul>
    </div>
</section>
@endsection
