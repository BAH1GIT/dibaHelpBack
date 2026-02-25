@extends('layouts.app')

@section('content')
<h1>Évaluer l’exécutant pour la mission : {{ $mission->title }}</h1>

<form method="POST" action="{{ route('conclusions.store', $mission) }}">
    @csrf
    <label>Note (1-5) :</label>
    <input type="number" name="rating" min="1" max="5" required>

    <label>Commentaire :</label>
    <textarea name="comment" maxlength="500"></textarea>

    <button type="submit">Envoyer l’évaluation</button>
</form>
@endsection
