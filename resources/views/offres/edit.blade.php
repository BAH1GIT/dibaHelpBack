<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier l'Offre pour : {{ $offre->mission->title }}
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

                @if($offre->mission->status === 'attribuer' || $offre->mission->status === 'completer')
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                    Cette offre ne peut plus être modifiée car la mission est déjà attribuée ou complétée.
                </div>
                @else

                <form action="{{ route('offres.update', $offre->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Montant --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Montant proposé (CFA)</label>
                        <input type="number" step="0.01" name="montant"
                            class="w-full border rounded px-3 py-2"
                            value="{{ old('montant', $offre->montant) }}" required>
                    </div>

                    {{-- Message --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Message (optionnel)</label>
                        <textarea name="message" rows="4"
                            class="w-full border rounded px-3 py-2">{{ old('message', $offre->message) }}</textarea>
                    </div>

                    {{-- Boutons --}}
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('offres.index') }}"
                            class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                            Annuler
                        </a>

                        <button type="submit"
                            class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                            Mettre à jour
                        </button>
                    </div>

                </form>
                @endif


            </div>
        </div>
    </div>

</x-app-layout>