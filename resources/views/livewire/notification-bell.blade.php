<div class="relative ms-3" x-data="{ open: false }">
    <button @click="open = !open" class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition duration-150 ease-in-out relative p-1">
        <svg class="h-6 w-6 text-gray-500 hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
        </svg>
        @if($unreadCount > 0)
            <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">
                {{ $unreadCount }}
            </span>
        @endif
    </button>

    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg overflow-hidden z-50 border border-gray-100" style="display: none;">
        <div class="py-2">
            <div class="px-4 py-2 text-sm font-semibold text-gray-700 border-b border-gray-100 flex justify-between items-center">
                <span>Notifications</span>
                <a href="{{ route('notifications') }}" class="text-xs text-blue-600 hover:underline">Voir tout</a>
            </div>
            <div class="max-h-64 overflow-y-auto">
                @forelse($notifications as $notification)
                    <div class="px-4 py-3 hover:bg-gray-50 border-b border-gray-100 last:border-0">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 pt-0.5">
                                @if($notification->data['type'] == 'location')
                                    <div class="p-1.5 bg-blue-100 text-blue-600 rounded-full">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @elseif($notification->data['type'] == 'alerte_fin')
                                    <div class="p-1.5 bg-red-100 text-red-600 rounded-full">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                @else
                                    <div class="p-1.5 bg-green-100 text-green-600 rounded-full">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $notification->data['message'] }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $notification->created_at->diffForHumans() }}</p>
                                <div class="mt-2 flex gap-2">
                                    <button wire:click="markAsRead('{{ $notification->id }}')" class="text-xs text-gray-400 hover:text-gray-600 underline">Marquer comme lu</button>
                                    <button wire:click="readAndRedirect('{{ $notification->id }}', '{{ $notification->data['url'] }}')" class="text-xs text-blue-600 hover:underline">Consulter</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-6 text-center text-sm text-gray-500">
                        Pas de nouvelles notifications.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
