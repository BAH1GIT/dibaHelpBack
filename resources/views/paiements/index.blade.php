<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mes Paiements</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 border">Mission</th>
                            <th class="p-3 border">Exécutant</th>
                            <th class="p-3 border">Montant (CFA)</th>
                            <th class="p-3 border">Statut</th>
                            <th class="p-3 border">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($paiements as $paiement)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 border">{{ $paiement->mission->title }}</td>
                                <td class="p-3 border">{{ $paiement->executant->name }}</td>
                                <td class="p-3 border">{{ number_format($paiement->montant, 2, ',', ' ') }}</td>
                                <td class="p-3 border">
                                    <span class="px-2 py-1 rounded 
                                        {{ $paiement->status == 'en_attente' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                        {{ $paiement->status == 'effectue' ? 'bg-green-200 text-green-800' : '' }}
                                        {{ $paiement->status == 'bloque' ? 'bg-red-200 text-red-800' : '' }}">
                                        {{ ucfirst($paiement->status) }}
                                    </span>
                                </td>
                                <td class="p-3 border">
                                    @if($paiement->status == 'bloque' && $paiement->mission->status == 'attribuer')
                                        <form action="{{ route('paiements.payer', $paiement->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                                                Payer
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-600">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
