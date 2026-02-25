@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2 class="mb-4">Modifier la conclusion de la mission</h2>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Message d’erreur --}}
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('conclusions.update', $conclusion->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Texte de la conclusion</label>
                    <textarea name="contenu" rows="5" class="form-control @error('contenu') is-invalid @enderror">{{ old('contenu', $conclusion->contenu) }}</textarea>

                    @error('contenu')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="{{ route('conclusions.index') }}" class="btn btn-secondary">Annuler</a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
