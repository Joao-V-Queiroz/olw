<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('Clients') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="mx-auto w-full max-w-7xl sm:px-6 lg:px-8">
            <div class="w-full px-4 sm:px-0">
                <div class="mb-4 sm:flex sm:items-center sm:justify-between">
                    <p class="text-sm text-gray-700 dark:text-gray-300">A list of all the clients.</p>
                    <a class="mt-2 text-sm text-blue-600 underline rounded-md sm:mt-0 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('clients.create') }}">
                        {{ __('Create client') }}
                    </a>
                </div>

                <div class="w-full overflow-hidden bg-white shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                    <div class="w-full overflow-x-auto">
                        <table class="w-full table-fixed divide-y divide-gray-300">
                            <colgroup>
                                <col class="w-[22%]">
                                <col class="w-[28%]">
                                <col class="w-[18%]">
                                <col class="w-[12%]">
                                <col class="w-[10%]">
                                <col class="w-[10%]">
                            </colgroup>
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-6 text-left text-sm font-semibold text-gray-900 sm:pl-6">Name</th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-sm font-semibold text-gray-900">Email</th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-sm font-semibold text-gray-900">City</th>
                                    <th scope="col" class="px-6 py-3.5 text-left text-sm font-semibold text-gray-900">State</th>
                                    <th scope="col" class="relative py-3.5 pl-6 pr-4 sm:pr-6">
                                        <span class="sr-only">Edit</span>
                                    </th>
                                    <th scope="col" class="relative py-3.5 pl-6 pr-4 sm:pr-6">
                                        <span class="sr-only">Delete</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($clients as $client)
                                    <tr>
                                        <td class="py-4 pl-4 pr-6 text-sm font-medium text-gray-900 truncate sm:pl-6">{{ $client->user->name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500 truncate">{{ $client->user->email }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500 truncate">{{ $client->address->city }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-500 truncate">{{ $client->address->state }}</td>
                                        <td class="relative py-4 pl-6 pr-4 text-sm font-medium text-right sm:pr-6">
                                            <a href="{{ route('clients.edit', $client->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                        </td>
                                        <td class="relative py-4 pl-6 pr-4 text-sm font-medium text-right sm:pr-6">
                                            delete
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4">
                    {{ $clients->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
