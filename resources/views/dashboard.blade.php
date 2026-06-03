<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Welcome message & Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 border border-gray-100">
                <div class="p-6 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Bonjour, {{ Auth::user()->name }}! 👋</h3>
                        <p class="text-gray-600">
                            @if(Auth::user()->role === 'admin')
                                Bienvenue sur votre espace d'administration AutoDrive Manager.
                            @else
                                Bienvenue sur votre espace client. Suivez vos réservations en toute simplicité.
                            @endif
                        </p>
                    </div>
                    @if(Auth::user()->role === 'admin')
                    <div>
                        <a href="{{ route('vehicles', ['action' => 'create']) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-md flex items-center gap-2 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Ajouter un véhicule
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            @if(Auth::user()->role === 'admin')
                @php
                    $totalVehicles = \App\Models\Vehicle::count();
                    $availableVehicles = \App\Models\Vehicle::where('statut', 'disponible')->count();
                    $activeRentalsCount = \App\Models\Rental::whereIn('statut', ['en_attente', 'en_cours'])->count();
                    $totalRevenue = \App\Models\Rental::where('statut', 'terminee')->sum('prix_total') + \App\Models\Sale::sum('prix_final');
                    $unreadNotifications = Auth::user()->unreadNotifications()->count();
                @endphp

                <!-- KPIs Admin -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-100 bg-red-50">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 truncate">Alertes</p>
                                <p class="text-2xl font-semibold text-red-600">{{ $unreadNotifications }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-100">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 truncate">Total Véhicules</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $totalVehicles }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-100">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 truncate">Disponibles</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $availableVehicles }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-100">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 truncate">Locations</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $activeRentalsCount }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-100">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 truncate">Revenus</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ number_format($totalRevenue, 0) }}$</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Admin Quick Actions & Tables -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Alertes Maintenance -->
                    @php
                        $maintenanceAlerts = \App\Models\Maintenance::whereHas('vehicle', function($q) {
                            $q->where('statut', 'maintenance');
                        })
                        ->where('date_sortie_prevue', '<=', now()->toDateString())
                        ->with('vehicle')
                        ->get();
                    @endphp

                    @if($maintenanceAlerts->count() > 0)
                    <div class="col-span-1 md:col-span-2 bg-orange-50 border-l-4 border-orange-500 p-4 rounded shadow-sm mb-6">
                        <div class="flex items-center gap-3">
                            <div class="text-orange-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-orange-800">Alertes de fin de maintenance ({{ $maintenanceAlerts->count() }})</h4>
                                <p class="text-sm text-orange-700">Certains véhicules doivent sortir de maintenance aujourd'hui ou sont en retard.</p>
                            </div>
                        </div>
                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($maintenanceAlerts as $m)
                                <div class="bg-white p-3 rounded border border-orange-200 shadow-sm flex justify-between items-center">
                                    <div>
                                        <div class="font-bold text-gray-800">{{ $m->vehicle->marque }} {{ $m->vehicle->modele }}</div>
                                        <div class="text-xs text-gray-500">Prévu le : {{ $m->date_sortie_prevue->format('d/m/Y') }}</div>
                                    </div>
                                    <a href="{{ route('maintenance') }}" class="text-orange-600 hover:text-orange-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Alertes Locations Expirées -->
                    @php
                        $rentalAlerts = \App\Models\Rental::whereIn('statut', ['confirmee', 'en_cours'])
                        ->where('date_fin', '<=', now()->toDateString())
                        ->with(['vehicle', 'customer'])
                        ->get();
                    @endphp

                    @if($rentalAlerts->count() > 0)
                    <div class="col-span-1 md:col-span-2 bg-red-50 border-l-4 border-red-500 p-4 rounded shadow-sm mb-6">
                        <div class="flex items-center gap-3">
                            <div class="text-red-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-red-800">Locations arrivant à échéance ({{ $rentalAlerts->count() }})</h4>
                                <p class="text-sm text-red-700">Ces locations se terminent aujourd'hui ou sont déjà expirées. Contactez les clients pour le retour.</p>
                            </div>
                        </div>
                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($rentalAlerts as $r)
                                <div class="bg-white p-3 rounded border border-red-200 shadow-sm flex justify-between items-center">
                                    <div>
                                        <div class="font-bold text-gray-800">{{ $r->vehicle->marque }} {{ $r->vehicle->modele }}</div>
                                        <div class="text-xs text-gray-600">{{ $r->customer->nom ?? 'Client' }}</div>
                                        <div class="text-[10px] text-red-500 font-bold">Fin prévue : {{ \Carbon\Carbon::parse($r->date_fin)->format('d/m/Y') }}</div>
                                    </div>
                                    <a href="{{ route('rentals') }}" class="text-red-600 hover:text-red-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Dernières Locations -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h4 class="font-bold text-gray-800">Dernières Locations</h4>
                            <a href="{{ route('rentals') }}" wire:navigate class="text-sm text-blue-600 hover:text-blue-800">Voir tout</a>
                        </div>
                        <div class="p-0">
                            <ul class="divide-y divide-gray-100">
                                @php $latestRentals = \App\Models\Rental::with(['vehicle', 'customer'])->latest()->take(5)->get(); @endphp
                                @forelse($latestRentals as $rental)
                                    <li class="px-6 py-3 hover:bg-gray-50 flex justify-between items-center">
                                        <div>
                                            <p class="text-sm font-semibold text-gray-800">{{ $rental->customer->nom ?? 'Client' }}</p>
                                            <p class="text-xs text-gray-500">{{ $rental->vehicle->marque ?? '' }} {{ $rental->vehicle->modele ?? '' }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-bold text-gray-900">{{ number_format($rental->prix_total, 0) }}$</p>
                                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($rental->date_debut)->format('d/m') }} - {{ \Carbon\Carbon::parse($rental->date_fin)->format('d/m') }}</p>
                                        </div>
                                    </li>
                                @empty
                                    <li class="px-6 py-4 text-sm text-gray-500 text-center">Aucune location récente.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <!-- Véhicules récents -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h4 class="font-bold text-gray-800">Véhicules récents</h4>
                            <a href="{{ route('vehicles') }}" wire:navigate class="text-sm text-blue-600 hover:text-blue-800">Gérer le parc</a>
                        </div>
                        <div class="p-0">
                            <ul class="divide-y divide-gray-100">
                                @php $latestVehicles = \App\Models\Vehicle::latest()->take(5)->get(); @endphp
                                @forelse($latestVehicles as $vehicle)
                                    <li class="px-6 py-3 hover:bg-gray-50 flex justify-between items-center">
                                        <div>
                                            <p class="text-sm font-semibold text-gray-800">{{ $vehicle->marque }} {{ $vehicle->modele }}</p>
                                            <p class="text-xs text-gray-500">Immat: {{ $vehicle->immatriculation }}</p>
                                        </div>
                                        <div>
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                @if($vehicle->statut === 'disponible') bg-green-100 text-green-800 
                                                @elseif($vehicle->statut === 'loue') bg-blue-100 text-blue-800 
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst($vehicle->statut) }}
                                            </span>
                                        </div>
                                    </li>
                                @empty
                                    <li class="px-6 py-4 text-sm text-gray-500 text-center">Aucun véhicule dans le parc.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            @else
                <!-- ESPACE CLIENT -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    @php
                        $customer = Auth::user()->customer;
                        $myRentals = $customer ? \App\Models\Rental::where('customer_id', $customer->id)->with('vehicle')->latest()->get() : collect();
                        $mySales = $customer ? \App\Models\Sale::where('customer_id', $customer->id)->with('vehicle')->latest()->get() : collect();
                        
                        $activeCount = $myRentals->whereIn('statut', ['en_attente', 'confirmee', 'en_cours'])->count();
                        $completedCount = $myRentals->where('statut', 'terminee')->count();
                        $totalSpent = $myRentals->where('statut_paiement', 'paye')->sum('prix_total') + $mySales->where('statut', 'payee')->sum('prix_final');
                    @endphp

                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-100">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 truncate">Réservations Actives</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $activeCount }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-100">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 truncate">Locations Terminées</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $completedCount }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-100">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 truncate">Total Dépensé</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ number_format($totalSpent, 0) }}$</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h4 class="font-bold text-gray-800">Historique de vos réservations</h4>
                    </div>
                    <div class="p-0 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Véhicule</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dates</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Paiement</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Contrat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($myRentals as $rental)
                                    <tr>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-semibold">{{ $rental->vehicle->marque }} {{ $rental->vehicle->modele }}</div>
                                            <div class="text-xs text-gray-500">{{ number_format($rental->prix_total, 0) }}$</div>
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            {{ \Carbon\Carbon::parse($rental->date_debut)->format('d/m/y') }} - {{ \Carbon\Carbon::parse($rental->date_fin)->format('d/m/y') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-xs rounded-full font-semibold 
                                                @if($rental->statut === 'en_attente') bg-yellow-100 text-yellow-800 
                                                @elseif($rental->statut === 'confirmee') bg-green-100 text-green-800 
                                                @elseif($rental->statut === 'en_cours') bg-blue-100 text-blue-800 
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst($rental->statut) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium {{ $rental->statut_paiement === 'paye' ? 'text-green-600' : 'text-orange-600' }}">
                                            {{ ucfirst($rental->statut_paiement) }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            @if($rental->statut === 'confirmee' || $rental->statut === 'en_cours')
                                                <a href="{{ route('rentals.contract', $rental) }}" class="text-blue-600 hover:underline text-sm">Télécharger</a>
                                            @else
                                                <span class="text-gray-400 text-xs">Indisponible</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Vous n'avez pas encore de réservations.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
