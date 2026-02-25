@extends('layouts.admin')

@section('content')
<h1>Dashboard Admin</h1>

<div class="stats">
    <div>Missions: {{ $missionsCount }}</div>
    <div>Offres: {{ $offresCount }}</div>
    <div>Paiements: {{ $paiementsCount }}</div>
    <div>Conclusions: {{ $conclusionsCount }}</div>
</div>

<h2>Missions récentes</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Client</th>
            <th>Titre</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($recentMissions as $mission)
            <tr>
                <td>{{ $mission->id }}</td>
                <td>{{ $mission->user->name }}</td>
                <td>{{ $mission->title }}</td>
                <td>{{ $mission->status }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
