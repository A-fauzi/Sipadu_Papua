<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Aset') }}
            </h2>
            
            @can('create', App\Models\Asset::class)
            <x-primary-button-link href="{{ route('assets.create') }}">
                + Tambah Aset Baru
            </x-primary-button-link>
            @endcan
        </div>
    </x-slot>

    <div x-data="{ formAction: '' }" class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <x-session-status class="mb-4" />
            <x-validation-errors class="mb-4" :errors="$errors" />
            
            <div x-data="{ formAction: '' }" class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <x-session-status class="mb-4" />
        <x-validation-errors class="mb-4" :errors="$errors" />

        <div class="mb-4 p-4 bg-white shadow-sm sm:rounded-lg">
            <form action="{{ route('assets.index') }}" method="GET">
                <div class="flex items-center">
                    <x-text-input 
                        type="text" 
                        name="search" 
                        class="block w-full" 
                        placeholder="Cari berdasarkan Nama Aset atau Kode Barang..." 
                        value="{{ request('search') }}" 
                    />
                    <x-primary-button class="ms-3">
                        Cari
                    </x-primary-button>
                </div>
            </form>
        </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Nama Barang</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Kode Barang</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Kategori</th>
                                    
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Status</th>
                                    
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($assets as $asset)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $asset->nama_barang }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $asset->kode_barang }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $asset->kategori_aset }}</td>
                                        
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $badgeClass = 'bg-gray-100 text-gray-800'; // Default: Belum Lengkap
                                                if ($asset->status_verifikasi == 'Lengkap') $badgeClass = 'bg-green-100 text-green-800';
                                                if ($asset->status_verifikasi == 'Perlu Koreksi') $badgeClass = 'bg-yellow-100 text-yellow-800';
                                            @endphp
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $badgeClass }}">
                                                {{ $asset->status_verifikasi }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                            <a href="{{ route('assets.show', $asset) }}" class="text-blue-600 hover:text-blue-900">Detail</a>
                                            
                                            @can('update', $asset)
                                            <a href="{{ route('assets.edit', $asset) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                            @endcan
                                            
                                            @can('delete', $asset)
                                            <button type="button" 
                                                    @click="
                                                        formAction = '{{ route('assets.destroy', $asset) }}'; 
                                                        $dispatch('open-modal', 'confirm-asset-deletion');
                                                    "
                                                    class="text-red-600 hover:text-red-900">
                                                Hapus
                                            </button>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                            Belum ada data aset.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $assets->appends(request()->query())->links() }}
                    </div>

                </div>
            </div>
        </div>

        <x-modal name="confirm-asset-deletion" focusable maxWidth="md">
            
            <form :action="formAction" method="POST" class="p-6">
                @csrf
                @method('DELETE')

                <h2 class="text-lg font-medium text-gray-900">
                    Anda yakin ingin menghapus aset ini?
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Setelah data aset dihapus, semua dokumen terkait juga akan terhapus secara permanen.
                </p>

                <div class="mt-6 flex justify-end">
                    <x-secondary-button type="button" @click="$dispatch('close')">
                        Batal
                    </x-secondary-button>

                    <x-danger-button type="submit" class="ms-3">
                        Ya, Hapus Aset
                    </x-danger-button>
                </div>
            </form>
        </x-modal>

    </div> 
</x-app-layout>
