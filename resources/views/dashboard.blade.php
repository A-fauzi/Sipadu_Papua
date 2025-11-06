<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Nilai Aset</p>
                    <p class="text-4xl font-bold text-indigo-600 mt-2">
                        Rp {{ number_format($stats['total_nilai'], 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Aset</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">
                            {{ number_format($stats['total_aset']) }} <span class="text-lg font-normal">Unit</span>
                        </p>
                    </div>
                </div>
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Aset Terverifikasi</p>
                        <p class="text-3xl font-bold text-green-600 mt-2">
                            {{ number_format($stats['aset_lengkap']) }} <span class="text-lg font-normal">Unit</span>
                        </p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Perlu Koreksi</F>
                        <p class="text-3xl font-bold text-yellow-500 mt-2">
                            {{ number_format($stats['perlu_koreksi']) }} <span class="text-lg font-normal">Unit</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="font-semibold text-lg text-gray-800 mb-4">Rekap Status Verifikasi</h3>
                        <ul class="space-y-2">
                            @foreach($chartStatus as $status)
                                <li class="flex justify-between text-sm">
                                    <span class="text-gray-600">{{ $status->status_verifikasi }}</span>
                                    <span class="font-medium text-gray-900">{{ $status->total }} Unit</span>
                                </li>
                            @endforeach
                        </ul>
                        </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="font-semibold text-lg text-gray-800 mb-4">Rekap Kondisi Aset</h3>
                        <ul class="space-y-2">
                            @foreach($chartKondisi as $kondisi)
                                <li class="flex justify-between text-sm">
                                    <span class="text-gray-600">{{ $kondisi->kondisi }}</span>
                                    <span class="font-medium text-gray-900">{{ $kondisi->total }} Unit</span>
                                </li>
                            @endforeach
                        </ul>
                        </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
