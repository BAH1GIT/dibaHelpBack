<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mes Offres
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-4 flex justify-end">
                <a href="{{ route('offres.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    + Nouvelle Offre
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if($offres->count() == 0)
                <p class="text-gray-600">Vous n'avez aucune offre pour le moment.</p>
            @else

                <div class="bg-white shadow rounded-lg p-6">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-100">
                            <tr class="border-b">
                                <th class="p-3">Mission</th>
                                <th class="p-3">Montant (CFA)</th>
                                <th class="p-3">Message</th>
                                <th class="p-3">Date</th>
                                <th class="p-3 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($offres as $offre)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3">{{ $offre->mission->title }}</td>
                                    <td class="p-3">{{ number_format($offre->montant, 2, ',', ' ') }}</td>
                                    <td class="p-3">{{ $offre->message ?? '-' }}</td>
                                    <td class="p-3">{{ $offre->created_at->format('d/m/Y H:i') }}</td>

                                    <td class="p-3 flex gap-2 justify-end">

                                        <a href="{{ route('offres.show', $offre->id) }}"
                                           class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                                            Voir
                                        </a>

                                        <a href="{{ route('offres.edit', $offre->id) }}"
                                           class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                            Modifier
                                        </a>

                                        <form action="{{ route('offres.destroy', $offre->id) }}" method="POST"
                                              onsubmit="return confirm('Supprimer cette offre ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                                Supprimer
                                            </button>
                                        </form>

                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @endif

        </div>
    </div>

</x-app-layout>
