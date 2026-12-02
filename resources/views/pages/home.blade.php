@extends('layouts.app')

@section('title', 'Phrasebook')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Valencia</p>
        <h1>Phrasebook</h1>
        <p>Phrasebook stores a phrase, the language, your attempt, and whether a speaker would accept it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Phrases</a>
        </div>
        <ul><li><strong>Phrase</strong> — stored on each Language Practice record.</li><li><strong>Language</strong> — stored on each Language Practice record.</li><li><strong>Your attempt</strong> — stored on each Language Practice record.</li><li><strong>Would pass</strong> — stored on each Language Practice record.</li></ul>
    </div>
</section>
@endsection
