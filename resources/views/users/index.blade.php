<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen User') }}
            </h2>
            <x-primary-button-link href="{{ route('users.create') }}">
                <span class="hidden sm:inline">+ Tambah User Baru</span>
                <span class="sm:hidden">+ Tambah</span>
            </x-primary-button-link>
        </div>
    </x-slot>

    <div x-data="{ showConfirmModal: false, formAction: '' }" class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <x-session-status class="mb-4" />
            <x-validation-errors class="mb-4" :errors="$errors" />

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 sm:p-6">

                    <!-- Mobile Card View -->
                    <div class="block lg:hidden space-y-4">
                        @forelse ($users as $user)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-medium text-gray-900 truncate">{{ $user->name }}</h3>
                                        <p class="text-sm text-gray-500 truncate mt-1">{{ $user->email }}</p>
                                    </div>
                                    <span class="ml-2 px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 whitespace-nowrap">
                                        {{ $user->getRoleNames()->first() ?? 'N/A' }}
                                    </span>
                                </div>
                                <div class="flex gap-2 pt-3 border-t border-gray-100">
                                    <a href="{{ route('users.edit', $user) }}" 
                                       class="flex-1 text-center px-3 py-2 text-sm font-medium text-indigo-600 hover:bg-indigo-50 rounded-md transition-colors">
                                        Edit
                                    </a>
                                    @can('delete', $user)
                                    <button type="button" 
                                            @click="
                                                formAction = '{{ route('users.destroy', $user) }}';
                                                $dispatch('open-modal', 'confirm-user-deletion');
                                            "
                                            class="flex-1 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50 rounded-md transition-colors">
                                        Hapus
                                    </button>
                                    @endcan
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <p class="mt-4 text-gray-500">Belum ada data user</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Desktop Table View -->
                    <div class="hidden lg:block overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($users as $user)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                {{ $user->getRoleNames()->first() ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('users.edit', $user) }}" 
                                                   class="text-indigo-600 hover:text-indigo-900 transition-colors">
                                                    Edit
                                                </a>
                                                @can('delete', $user)
                                                <button type="button" 
                                                        @click="
                                                            formAction = '{{ route('users.destroy', $user) }}';
                                                            $dispatch('open-modal', 'confirm-user-deletion');
                                                        "
                                                        class="text-red-600 hover:text-red-900 transition-colors">
                                                    Hapus
                                                </button>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-12 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                            </svg>
                                            <p class="mt-4 text-gray-500">Belum ada data user</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($users->hasPages())
                    <div class="mt-6 border-t border-gray-200 pt-4">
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

                <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
                    <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>

                <h2 class="text-lg font-semibold text-gray-900 text-center">
                    Hapus User?
                </h2>
                <p class="mt-2 text-sm text-gray-600 text-center">
                    Tindakan ini tidak dapat dibatalkan. Semua data user akan dihapus secara permanen.
                </p>

                <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-center gap-3">
                    <x-secondary-button type="button" @click="$dispatch('close')" class="w-full sm:w-auto justify-center">
                        Batal
                    </x-secondary-button>

                    <x-danger-button type="submit" class="w-full sm:w-auto justify-center">
                        Ya, Hapus
                    </x-danger-button>
                </div>
            </form>
        </x-modal>

    </div>
</x-app-layout>