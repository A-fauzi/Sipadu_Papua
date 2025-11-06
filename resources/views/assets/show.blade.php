<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Aset: {{ $asset->nama_barang }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-session-status class="mb-4" />
            <x-validation-errors class="mb-4" :errors="$errors" />

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('assets.index') }}" class="text-sm text-blue-600 hover:text-blue-900">&larr; Kembali ke Daftar Aset</a>

                    <div class="mt-4 border-t pt-4">
                        <h3 class="text-lg font-medium">Informasi Aset</h3>
                        <dl class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2">
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Kode Barang</dt><dd class="text-gray-900">{{ $asset->kode_barang }}</dd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Kategori</dt><dd class="text-gray-900">{{ $asset->kategori_aset }}</dd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Tahun Pengadaan</dt><dd class="text-gray-900">{{ $asset->tahun_pengadaan }}</dd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Nilai Perolehan</dt><dd class="text-gray-900">Rp {{ number_format($asset->nilai_perolehan, 2, ',', '.') }}</dd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Kondisi</dt><dd class="text-gray-900">{{ $asset->kondisi }}</dd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Status Penggunaan</dt><dd class="text-gray-900">{{ $asset->status_penggunaan }}</dd></div>
                            <div class="col-span-2"><dt class="font-medium text-gray-500">Lokasi</dt><dd class="text-gray-900">{{ $asset->lokasi }}</dd></div>
                        </dl>
                    </div>

                    <div class="mt-4 border-t pt-4">
                        <h3 class="text-lg font-medium">Informasi Penanggung Jawab</h3>
                        <dl class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2">
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Diinput oleh</dt><dd class="text-gray-900">{{ $asset->createdBy->name ?? 'N/A' }}</gdd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Tanggal Input</dt><dd class="text-gray-900">{{ $asset->created_at->format('d M Y') }}</gdd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Penanggung Jawab</dt><dd class="text-gray-900">{{ $asset->penanggungJawab->name ?? 'N/A' }}</gdd></div>
                        </dl>
                    </div>

                    <div class="mt-6 flex justify-end">
                        @can('update', $asset)
                            <x-primary-button-link href="{{ route('assets.edit', $asset) }}">
                                Edit Aset Ini
                            </x-primary-button-link>
                        @endcan
                    </div>
                </div>
            </div>

            </div>
    </div>
</x-app-layout>
