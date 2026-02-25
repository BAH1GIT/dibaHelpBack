<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier la Mission : {{ $mission->title }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                {{-- Affichage des erreurs --}}
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                        <ul class="list-disc ml-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('missions.update', $mission->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Titre --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Titre</label>
                        <input type="text" name="title" maxlength="30"
                               class="w-full border rounded px-3 py-2"
                               value="{{ old('title', $mission->title) }}" required>
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Description</label>
                        <textarea name="description" rows="4"
                                  class="w-full border rounded px-3 py-2"
                                  required>{{ old('description', $mission->description) }}</textarea>
                    </div>

                    {{-- Budget --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="block font-semibold mb-1">Budget minimum (CFA)</label>
                            <input type="number" step="0.01" name="budget_min"
                                   class="w-full border rounded px-3 py-2"
                                   value="{{ old('budget_min', $mission->budget_min) }}" required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Budget maximum (CFA)</label>
                            <input type="number" step="0.01" name="budget_max"
                                   class="w-full border rounded px-3 py-2"
                                   value="{{ old('budget_max', $mission->budget_max) }}">
                        </div>

                    </div>

                    {{-- Date limite --}}
                    <div class="mt-4 mb-4">
                        <label class="block font-semibold mb-1">Date limite</label>
                        <input type="date" name="date_limit"
                               class="w-full border rounded px-3 py-2"
                               value="{{ old('date_limit', $mission->date_limit) }}">
                    </div>

                    {{-- Status --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Statut</label>

                        <select name="status" class="w-full border rounded px-3 py-2" required>
                            <option value="en_attente"
                                    {{ $mission->status == 'en_attente' ? 'selected' : '' }}>
                                En attente
                            </option>

                            <option value="reception_offre"
                                    {{ $mission->status == 'reception_offre' ? 'selected' : '' }}>
                                Réception d’offres
                            </option>

                            <option value="attribuer"
                                    {{ $mission->status == 'attribuer' ? 'selected' : '' }}>
                                Attribuée
                            </option>

                            <option value="completer"
                                    {{ $mission->status == 'completer' ? 'selected' : '' }}>
                                Complétée
                            </option>
                        </select>
                    </div>

                    {{-- Boutons --}}
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('missions.index') }}"
                           class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                            Annuler
                        </a>

                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Enregistrer les modifications
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>
