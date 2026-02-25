@extends('layouts.app')

@section('content')
<h1>Mes évaluations</h1>
<ul>
@foreach($conclusions as $conclusion)
    <li>
        Mission: {{ $conclusion->mission->title }} - Note: {{ $conclusion->rating }}
        <br>Commentaire: {{ $conclusion->comment }}
    </li>
@endforeach
</ul>
@endsection
