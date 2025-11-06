<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Manajemen User') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola pengguna dan hak akses sistem.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <x-primary-button-link href="{{ route('users.create') }}" class="inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah User
                </x-primary-button-link>
            </div>
        </div>
    </x-slot>

    <div x-data="{ showConfirmModal: false, formAction: '', userName: '' }" class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-4 space-y-3">
                <x-session-status />
                <x-validation-errors :errors="$errors" />
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="overflow-x-auto relative shadow-md sm:rounded-lg border border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nama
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
                                            <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-600">{{ $user->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ $user->getRoleNames()->first() ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                            <a href="{{ route('users.edit', $user) }}" 
                                               class="text-indigo-600 hover:text-indigo-900">
                                                Edit
                                            </a>
                                            @can('delete', $user)
                                            <button type="button" 
                                                    @click="
                                                        formAction = '{{ route('users.destroy', $user) }}';
                                                        userName = '{{ $user->name }}';
                                                        $dispatch('open-modal', 'confirm-user-deletion');
                                                    "
                                                    class="text-red-600 hover:text-red-900">
                                                Hapus
                                            </button>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-16 text-center text-gray-500">
                                            Belum ada data user.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($users->hasPages())
                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>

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
                    Anda akan menghapus user <span class="font-semibold text-gray-900" x-text="userName"></span>.
                </p>
                <p class="text-sm text-gray-500 text-center">
                    Tindakan ini tidak dapat dibatalkan.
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
                        Ya, Hapus User
                    </x-danger-button>
                </div>
            </form>
        </x-modal>

    </div>
</x-app-layout>
