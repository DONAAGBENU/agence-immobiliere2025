// resources/views/admin/property-requests/index.blade.php
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Demandes de propriétés
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-xl rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between mb-6">
                        <div class="flex space-x-4">
                            <a href="{{ route('admin.requests.index', ['type' => 'all']) }}" 
                               class="{{ request('type') === 'all' ? 'bg-blue-600' : 'bg-gray-700' }} px-4 py-2 rounded-md text-white">
                                Toutes
                            </a>
                            <a href="{{ route('admin.requests.index', ['type' => 'buy']) }}" 
                               class="{{ request('type') === 'buy' ? 'bg-blue-600' : 'bg-gray-700' }} px-4 py-2 rounded-md text-white">
                                Achats
                            </a>
                            <a href="{{ route('admin.requests.index', ['type' => 'rent']) }}" 
                               class="{{ request('type') === 'rent' ? 'bg-blue-600' : 'bg-gray-700' }} px-4 py-2 rounded-md text-white">
                                Locations
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-700">
                            <thead class="bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Bien</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Client</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Contact</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Statut</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-gray-800 divide-y divide-gray-700">
                                @foreach($requests as $request)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <img class="h-10 w-10 rounded-md" src="{{ $request->property->first_image_url }}" alt="">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-white">{{ $request->property->titre }}</div>
                                                <div class="text-sm text-gray-400">{{ $request->property->location }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-white">{{ $request->full_name }}</div>
                                        <div class="text-sm text-gray-400">{{ $request->id_number }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $request->request_type === 'buy' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                            {{ $request->request_type === 'buy' ? 'Achat' : 'Location' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                        <div>{{ $request->phone }}</div>
                                        <div>{{ $request->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $request->status === 'new' ? 'bg-yellow-100 text-yellow-800' : 
                                               ($request->status === 'contacted' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') }}">
                                            {{ $request->status === 'new' ? 'Nouveau' : 
                                              ($request->status === 'contacted' ? 'Contacté' : 'Traité') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('admin.requests.show', $request) }}" class="text-blue-500 hover:text-blue-400 mr-3">Voir</a>
                                        <a href="https://wa.me/{{ $request->phone }}" class="text-green-500 hover:text-green-400 mr-3">WhatsApp</a>
                                        <a href="mailto:{{ $request->email }}" class="text-indigo-500 hover:text-indigo-400">Email</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $requests->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>  