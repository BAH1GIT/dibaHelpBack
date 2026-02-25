<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Paiements reçus</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 border">Mission</th>
                            <th class="p-3 border">Client</th>
                            <th class="p-3 border">Montant (CFA)</th>
                            <th class="p-3 border">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($paiements as $paiement)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 border">{{ $paiement->mission->title }}</td>
                                <td class="p-3 border">{{ $paiement->client->name }}</td>
                                <td class="p-3 border">{{ number_format($paiement->montant, 2, ',', ' ') }}</td>
                                <td class="p-3 border">
                                    <span class="px-2 py-1 rounded 
                                        {{ $paiement->status == 'en_attente' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                        {{ $paiement->status == 'effectue' ? 'bg-green-200 text-green-800' : '' }}
                                        {{ $paiement->status == 'bloque' ? 'bg-red-200 text-red-800' : '' }}">
                                        {{ ucfirst($paiement->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
