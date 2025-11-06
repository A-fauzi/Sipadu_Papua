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

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @livewire('search-assets')
        </div>
    </div>

</x-app-layout>
