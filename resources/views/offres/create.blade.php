<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nouvelle Offre
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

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

                <form action="{{ route('offres.store') }}" method="POST">
                    @csrf

                    {{-- Mission --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Mission</label>
                        <select name="mission_id" class="w-full border rounded px-3 py-2" required>
                            @foreach($missions as $mission)
                            <option value="{{ $mission->id }}">
                                {{ $mission->title }}
                                ({{ number_format($mission->budget_min, 0, ',', ' ') }} - {{ number_format($mission->budget_max, 0, ',', ' ') }} CFA)
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Montant --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Montant (CFA)</label>
                        <input type="number" step="0.01" name="montant"
                            class="w-full border rounded px-3 py-2"
                            value="{{ old('montant') }}" required>
                    </div>

                    {{-- Message --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Message (optionnel)</label>
                        <textarea name="message" rows="4"
                            class="w-full border rounded px-3 py-2">{{ old('message') }}</textarea>
                    </div>

                    {{-- Boutons --}}
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('offres.index') }}"
                            class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                            Annuler
                        </a>

                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Envoyer l’offre
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>