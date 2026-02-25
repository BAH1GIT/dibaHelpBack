<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mission : {{ $mission->title }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- Informations de la mission --}}
            <div class="bg-white shadow rounded-lg p-6 mb-6">

                <h3 class="text-lg font-bold mb-3">Informations de la mission</h3>

                <p><strong>Titre :</strong> {{ $mission->title }}</p>
                <p><strong>Description :</strong> {{ $mission->description }}</p>
                <p><strong>Budget :</strong>
                    {{ number_format($mission->budget_min, 0, ',', ' ') }} CFA
                    -
                    {{ number_format($mission->budget_max, 0, ',', ' ') }} CFA
                </p>
                <p><strong>Date limite :</strong> 
                    {{ $mission->date_limit ?? 'Aucune date' }}
                </p>
                <p><strong>Status :</strong>
                    <span class="px-2 py-1 rounded bg-gray-200 text-gray-700">
                        {{ ucfirst(str_replace('_', ' ', $mission->status)) }}
                    </span>
                </p>

                {{-- Boutons actions --}}
                <div class="flex gap-3 mt-4">
                    <a href="{{ route('missions.index') }}"
                       class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                        Retour
                    </a>

                    <a href="{{ route('missions.edit', $mission->id) }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Modifier
                    </a>

                    <form action="{{ route('missions.destroy', $mission->id) }}" method="POST"
                          onsubmit="return confirm('Supprimer cette mission ?')">
                        @csrf
                        @method('DELETE')
                        <button class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Supprimer
                        </button>
                    </form>
                </div>

            </div>

            {{-- Offres reçues --}}
            <div class="bg-white shadow rounded-lg p-6">

                <h3 class="text-lg font-bold mb-3">Offres reçues</h3>

                @if ($mission->offres->count() == 0)

                    <p class="text-gray-600">Aucune offre reçue pour le moment.</p>

                @else

                    <table class="w-full text-left border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-2 border">Exécutant</th>
                                <th class="p-2 border">Montant</th>
                                <th class="p-2 border">Message</th>
                                <th class="p-2 border">Date</th>
                                <th class="p-2 border">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($mission->offres as $offre)
                                <tr>
                                    <td class="p-2 border">{{ $offre->executant->name }}</td>

                                    <td class="p-2 border">
                                        {{ number_format($offre->montant, 0, ',', ' ') }} CFA
                                    </td>

                                    <td class="p-2 border">{{ $offre->message ?? '-' }}</td>

                                    <td class="p-2 border">{{ $offre->created_at->diffForHumans() }}</td>

                                    <td class="p-2 border">
                                        <a href="{{ route('offres.show', $offre->id) }}"
                                           class="bg-blue-600 text-white px-3 py-1 rounded">
                                            Voir
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>
