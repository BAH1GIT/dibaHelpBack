@extends('layouts.admin')

@section('content')
<h1>Toutes les missions</h1>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Client</th>
            <th>Titre</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($missions as $mission)
            <tr>
                <td>{{ $mission->id }}</td>
                <td>{{ $mission->user->name }}</td>
                <td>{{ $mission->title }}</td>
                <td>{{ $mission->status }}</td>
                <td>
                    <a href="{{ route('admin.missions.edit', $mission->id) }}">Modifier</a>
                    <form action="{{ route('admin.missions.destroy', $mission->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
        