<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center">
            <div>
                <h2 class="text-2xl font-semibold text-gray-800">
                    {{ __('Manajemen User') }}
                </h2>
                <p class="mt-1.5 text-base text-gray-500">
                    Kelola pengguna dan hak akses sistem
                </p>
            </div>
            <div class="flex items-center gap-3">
                <x-primary-button-link href="{{ route('users.create') }}" class="inline-flex items-center px-5 py-2.5 text-base">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="sm:hidden">Tambah</span>
                    <span class="hidden sm:inline">Tambah User</span>
                </x-primary-button-link>
            </div>
        </div>
    </x-slot>

    <div x-data="{ showConfirmModal: false, formAction: '', userName: '' }" class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Alert Messages -->
            <div class="mb-6 space-y-4">
                <x-session-status class="mb-4" />
                <x-validation-errors class="mb-4" :errors="$errors" />
            </div>

            <!-- Main Content Card -->
            <div class="bg-white shadow-sm sm:rounded-2xl border border-gray-200">
                
                <!-- Card Header with Stats (Optional) -->
                <div class="px-5 py-5 sm:px-7 sm:py-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-base text-gray-600">
                                Total User: <span class="text-gray-800 font-semibold text-lg">{{ $users->total() }}</span>
                            </p>
                        </div>
                        <!-- Search/Filter bisa ditambahkan di sini -->
                    </div>
                </div>

                <div class="p-0">
                    <!-- Mobile Card View -->
                    <div class="block lg:hidden">
                        @forelse ($users as $user)
                            <div class="border-b border-gray-200 last:border-b-0 hover:bg-gray-50 transition-colors">
                                <div class="p-4">
                                    <div class="flex items-start justify-between mb-3">
                                        <div class="flex-1 min-w-0 mr-3">
                                            <div class="flex items-center gap-2 mb-1">
                                                <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center">
                                                    <span class="text-white font-semibold text-sm">
                                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                                    </span>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <h3 class="font-semibold text-gray-900 truncate">{{ $user->name }}</h3>
                                                    <p class="text-sm text-gray-500 truncate">{{ $user->email }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 whitespace-nowrap">
                                            {{ $user->getRoleNames()->first() ?? 'N/A' }}
                                        </span>
                                    </div>
                                    
                                    <div class="flex gap-2 pt-3">
                                        <a href="{{ route('users.edit', $user) }}" 
                                           class="flex-1 inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-indigo-700 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </a>
                                        @can('delete', $user)
                                        <button type="button" 
                                                @click="
                                                    formAction = '{{ route('users.destroy', $user) }}';
                                                    userName = '{{ $user->name }}';
                                                    $dispatch('open-modal', 'confirm-user-deletion');
                                                "
                                                class="flex-1 inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded-lg transition-colors">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-16 px-4">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-sm font-medium text-gray-900 mb-1">Belum ada user</h3>
                                <p class="text-sm text-gray-500 mb-4">Mulai dengan menambahkan user pertama Anda</p>
                                <x-primary-button-link href="{{ route('users.create') }}" class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    Tambah User
                                </x-primary-button-link>
                            </div>
                        @endforelse
                    </div>

                    <!-- Desktop Table View -->
                    <div class="hidden lg:block">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            User
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Email
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Role
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse ($users as $user)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center">
                                                        <span class="text-white font-semibold text-sm">
                                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                                        </span>
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-600">{{ $user->email }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    {{ $user->getRoleNames()->first() ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex justify-end items-center gap-2">
                                                    <a href="{{ route('users.edit', $user) }}" 
                                                       class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-indigo-700 hover:text-indigo-900 hover:bg-indigo-50 rounded-md transition-colors"
                                                       title="Edit user">
                                                        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                        Edit
                                                    </a>
                                                    @can('delete', $user)
                                                    <button type="button" 
                                                            @click="
                                                                formAction = '{{ route('users.destroy', $user) }}';
                                                                userName = '{{ $user->name }}';
                                                                $dispatch('open-modal', 'confirm-user-deletion');
                                                            "
                                                            class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-red-700 hover:text-red-900 hover:bg-red-50 rounded-md transition-colors"
                                                            title="Hapus user">
                                                        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                        Hapus
                                                    </button>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-16 text-center">
                                                <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                                                    <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                                    </svg>
                                                </div>
                                                <h3 class="text-sm font-medium text-gray-900 mb-1">Belum ada user</h3>
                                                <p class="text-sm text-gray-500 mb-4">Mulai dengan menambahkan user pertama Anda</p>
                                                <x-primary-button-link href="{{ route('users.create') }}" class="inline-flex items-center">
                                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                    Tambah User
                                                </x-primary-button-link>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pagination -->
                    @if($users->hasPages())
                    <div class="px-4 py-4 sm:px-6 border-t border-gray-200 bg-gray-50">
                        {{ $users->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <x-modal 
            name="confirm-user-deletion" 
            focusable 
            maxWidth="md">
            
            <form :action="formAction" method="POST" class="p-6">
                @csrf
                @method('DELETE')

                <div class="flex items-center justify-center w-14 h-14 mx-auto bg-red-100 rounded-full mb-4">
                    <svg class="w-7 h-7 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>

                <h2 class="text-xl font-semibold text-gray-900 text-center mb-2">
                    Hapus User?
                </h2>
                <p class="text-sm text-gray-600 text-center mb-1">
                    Anda akan menghapus user <span class="font-semibold text-gray-900" x-text="userName"></span>
                </p>
                <p class="text-sm text-gray-500 text-center">
                    Tindakan ini tidak dapat dibatalkan dan semua data akan dihapus permanen.
                </p>

                <div class="mt-6 flex flex-col-reverse sm:flex-row gap-3 sm:justify-center">
                    <x-secondary-button 
                        type="button" 
                        @click="$dispatch('close')" 
                        class="w-full sm:w-auto justify-center px-6">
                        Batal
                    </x-secondary-button>

                    <x-danger-button 
                        type="submit" 
                        class="w-full sm:w-auto justify-center px-6">
                        <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Ya, Hapus User
                    </x-danger-button>
                </div>
            </form>
        </x-modal>

    </div>
</x-app-layout>