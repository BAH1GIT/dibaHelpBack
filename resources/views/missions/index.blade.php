<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mes Missions
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-4">
                <a href="{{ route('missions.create') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">
                    + Nouvelle Mission
                </a>
            </div>

            <div class="bg-white shadow rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if($missions->count() == 0)
                    <p class="text-gray-600">Vous n’avez aucune mission pour le moment.</p>
                @else

                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b">
                                <th class="p-3">Titre</th>
                                <th class="p-3">Budget</th>
                                <th class="p-3">Date limite</th>
                                <th class="p-3">Statut</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($missions as $mission)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3 font-medium">{{ $mission->title }}</td>

                                    <td class="p-3">
                                        {{ number_format($mission->budget_min, 2, ',', ' ') }} CFA
                                        –
                                        {{ number_format($mission->budget_max, 2, ',', ' ') }} CFA
                                    </td>

                                    <td class="p-3">
                                        {{ $mission->date_limit ? $mission->date_limit : 'Aucune' }}
                                    </td>

                                    <td class="p-3">
                                        <span class="px-3 py-1 rounded text-white
                                            @if($mission->status == 'en_attente') bg-gray-600
                                            @elseif($mission->status == 'reception_offre') bg-blue-600
                                            @elseif($mission->status == 'attribuer') bg-yellow-500
                                            @elseif($mission->status == 'completer') bg-green-600
                                            @endif">
                                            {{ ucfirst(str_replace('_', ' ', $mission->status)) }}
                                        </span>
                                    </td>

                                    <td class="p-3 text-right flex items-center gap-2 justify-end">

                                        {{-- Voir --}}
                                        <a href="{{ route('missions.show', $mission->id) }}"
                                           class="text-blue-600 hover:underline">
                                            Voir
                                        </a>

                                        {{-- Editer --}}
                                        <a href="{{ route('missions.edit', $mission->id) }}"
                                           class="text-yellow-600 hover:underline">
                                            Modifier
                                        </a>

                                        {{-- Supprimer --}}
                                        <form action="{{ route('missions.destroy', $mission->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Supprimer cette mission ?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600 hover:underline">
                                                Supprimer
                                            </button>
                                        </form>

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
