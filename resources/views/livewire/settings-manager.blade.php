<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Paramètres du Site</h2>
                    @if($successMessage)
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded relative">
                            {{ $successMessage }}
                        </div>
                    @endif
                </div>

                <form wire:submit.prevent="saveSettings" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Site Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nom du site</label>
                            <input type="text" wire:model="settings.site_name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- WhatsApp Number -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Numéro WhatsApp (ex: +243...)</label>
                            <input type="text" wire:model="settings.whatsapp_number" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Contact Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email de contact</label>
                            <input type="email" wire:model="settings.contact_email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Currency -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Devise (ex: $, CDF)</label>
                            <input type="text" wire:model="settings.currency" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Agency Address -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Adresse de l'agence</label>
                            <textarea wire:model="settings.agency_address" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-150">
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h3 class="text-lg font-bold text-blue-800 mb-2">💡 Conseil</h3>
            <p class="text-sm text-blue-700">
                Ces paramètres sont utilisés sur tout le site : dans l'en-tête, sur les reçus PDF, les contrats de location et pour le bouton de contact WhatsApp. Assurez-vous que les informations sont correctes pour vos clients.
            </p>
        </div>
    </div>
</div>
