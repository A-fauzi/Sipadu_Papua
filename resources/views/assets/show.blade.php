<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Aset: {{ $asset->nama_barang }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6"> 
            
            <x-session-status class="mb-4" :status="session('success')" />
            <x-validation-errors class="mb-4" :errors="$errors" />

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('assets.index') }}" class="text-sm text-blue-600 hover:text-blue-900">&larr; Kembali ke Daftar Aset</a>
                    
                    <div class="mt-4 border-t pt-4">
                        <h3 class="text-lg font-medium">Informasi Aset</h3>
                        <dl class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2">
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Nama Barang</dt><dd class="text-gray-900">{{ $asset->nama_barang }}</dd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Kode Barang</dt><dd class="text-gray-900">{{ $asset->kode_barang }}</dd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Kategori</dt><dd class="text-gray-900">{{ $asset->kategori_aset }}</dd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Tahun Pengadaan</dt><dd class="text-gray-900">{{ $asset->tahun_pengadaan }}</dd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Nilai Perolehan</dt><dd class="text-gray-900">Rp {{ number_format($asset->nilai_perolehan, 0, ',', '.') }}</dd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Kondisi</dt><dd class="text-gray-900">{{ $asset->kondisi }}</dd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Status Penggunaan</dt><dd class="text-gray-900">{{ $asset->status_penggunaan }}</dd></div>
                            <div class="col-span-2"><dt class="font-medium text-gray-500">Lokasi</dt><dd class="text-gray-900">{{ $asset->lokasi }}</dd></div>
                        </dl>
                    </div>

                    <div class="mt-4 border-t pt-4 p-6">
                        <h3 class="text-lg font-medium">Informasi Penanggung Jawab</h3>
                        <dl class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2">
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Diinput oleh</dt><dd class="text-gray-900">{{ $asset->createdBy->name ?? 'N/A' }}</gdd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Tanggal Input</dt><dd class="text-gray-900">{{ $asset->created_at->format('d M Y') }}</gdd></div>
                            <div class="col-span-1"><dt class="font-medium text-gray-500">Penanggung Jawab</dt><dd class="text-gray-900">{{ $asset->penanggungJawab->name ?? 'N/A' }}</gdd></div>
                        </dl>
                    </div>

                    <div class="p-6 pt-4 flex justify-end bg-gray-50">
                        @can('update', $asset)
                            <x-primary-button-link href="{{ route('assets.edit', $asset) }}">
                                Edit Aset Ini
                            </x-primary-button-link>
                        @endcan
                    </div>
                </div>
            </div>

            @can('verify', $asset)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    <h3 class="text-lg font-medium">Panel Verifikasi</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Ubah status kelengkapan data dan dokumen aset ini.
                    </p>
                    <form action="{{ route('assets.verify', $asset) }}" method="POST" class="mt-4 space-y-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <x-input-label for="status_verifikasi" value="Ubah Status Verifikasi" />
                            <select id="status_verifikasi" name="status_verifikasi" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="Lengkap" @selected(old('status_verifikasi', $asset->status_verifikasi) == 'Lengkap')>Lengkap</option>
                                <option value="Perlu Koreksi" @selected(old('status_verifikasi', $asset->status_verifikasi) == 'Perlu Koreksi')>Perlu Koreksi</option>
                                <option value="Belum Lengkap" @selected(old('status_verifikasi', $asset->status_verifikasi) == 'Belum Lengkap')>Belum Lengkap</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="catatan" value="Catatan (Wajib jika 'Perlu Koreksi')" />
                            <textarea id="catatan" name="catatan" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('catatan') }}</textarea>
                            <x-input-error :messages="$errors->get('catatan')" class="mt-2" />
                        </div>
                        <div class="flex justify-end">
                            <x-primary-button>Simpan Status</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
            @endcan

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium">Riwayat Verifikasi</h3>
                    <div class="mt-4 space-y-4">
                        @forelse ($asset->verificationLogs as $log)
                            <div class="p-3 border rounded-md">
                                <p class="text-sm">
                                    Status diubah dari 
                                    <strong class="font-medium">{{ $log->status_sebelum }}</strong> 
                                    menjadi 
                                    <strong class="font-medium">{{ $log->status_sesudah }}</strong>
                                </p>
                                <p class="text-xs text-gray-500">
                                    Oleh: {{ $log->user->name ?? 'Sistem' }} 
                                    pada {{ $log->created_at->format('d M Y, H:i') }}
                                </p>
                                @if($log->catatan)
                                    <p class="mt-2 text-sm text-gray-700 bg-yellow-50 p-2 rounded">
                                        <strong>Catatan:</strong> {{ $log->catatan }}
                                    </p>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Belum ada riwayat verifikasi.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            @can('update', $asset)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium">Unggah Dokumen</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Unggah file pendukung seperti Sertifikat, SK, Foto, dll. (Max 10MB).
                    </p>
                    
                    <form action="{{ route('assets.documents.store', $asset) }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-1">
                                <x-input-label for="jenis_dokumen" value="Jenis Dokumen" />
                                <select id="jenis_dokumen" name="jenis_dokumen" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="Sertifikat">Sertifikat</option>
                                    <option value="SK Penetapan">SK Penetapan</option>
                                    <option value="Bukti Pengadaan">Bukti Pengadaan</option>
                                    <option value="Foto Barang">Foto Barang</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <x-input-label for="file" value="Pilih File" />
                                <input id="file" name="file" type="file" class="block mt-1 w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-blue-50 file:text-blue-700
                                    hover:file:bg-blue-100" required />
                                <x-input-error :messages="$errors->get('file')" class="mt-2" />
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <x-primary-button>Unggah Dokumen</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
            @endcan

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium">Dokumen Terlampir</h3>
                    <div class="mt-4 space-y-4">
                        @forelse ($asset->documents as $doc)
                            <div class="flex items-center justify-between p-3 border rounded-md">
                                <div>
                                    <a href="{{ Storage::url($doc->path_file) }}" target="_blank" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                        {{ $doc->nama_file_original }}
                                    </a>
                                    <p class="text-xs text-gray-500">
                                        Jenis: {{ $doc->jenis_dokumen }} | 
                                        Diunggah oleh: {{ $doc->uploadedBy->name ?? 'N/A' }}
                                    </p>
                                </div>
                                @can('update', $asset)
                                    <form action="{{ route('documents.destroy', $doc) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus dokumen ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                @endcan
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Belum ada dokumen yang diunggah.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium">Riwayat Perubahan Data (Audit Log)</h3>
                    <div class="mt-4 space-y-6">
                        
                        @forelse ($asset->audits->sortByDesc('created_at') as $audit)
                            <div class="flex gap-3">
                                <div class="flex flex-col items-center">
                                    <span class="flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full ring-8 ring-white">
                                        <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                    </span>
                                    @if (!$loop->last)
                                        <div class="flex-1 w-px bg-gray-200"></div>
                                    @endif
                                </div>
    
                                <div class="flex-1 pb-6">
                                    <div class="flex justify-between items-center">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $audit->user->name ?? 'User Tidak Dikenal' }}
                                        </p>
                                        <span class="text-xs text-gray-500">
                                            {{ $audit->created_at->format('d M Y, H:i') }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600">
                                        Melakukan aksi: <strong class="font-medium text-blue-600 uppercase">{{ $audit->event }}</strong>
                                    </p>
    
                                    <div class="mt-2 text-xs">
                                        @if($audit->event == 'updated')
                                            <h4 class="font-semibold mb-1">Perubahan:</h4>
                                            <table class="min-w-full divide-y divide-gray-200 border">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-2 py-1 text-left">Kolom</th>
                                                        <th class="px-2 py-1 text-left">Data Lama</th>
                                                        <th class="px-2 py-1 text-left">Data Baru</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white divide-y divide-gray-200">
                                                    @foreach($audit->old_values as $field => $value)
                                                        @if(isset($audit->new_values[$field]) && $audit->new_values[$field] != $value)
                                                            <tr>
                                                                <td class="px-2 py-1 font-medium">{{ $field }}</td>
                                                                <td class="px-2 py-1 text-red-600">
                                                                    @if(in_array($field, ['created_by_id', 'penanggung_jawab_id']))
                                                                        {{ $usersMap[$value] ?? $value }}
                                                                    @else
                                                                        {{ $value }}
                                                                    @endif
                                                                </td>
                                                                <td class="px-2 py-1 text-green-600">
                                                                    @if(in_array($field, ['created_by_id', 'penanggung_jawab_id']))
                                                                        {{ $usersMap[$audit->new_values[$field]] ?? $audit->new_values[$field] }}
                                                                    @else
                                                                        {{ $audit->new_values[$field] }}
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @elseif($audit->event == 'created')
                                            <h4 class="font-semibold mb-1">Data Dibuat:</h4>
                                            <ul class="list-disc list-inside">
                                                @foreach($audit->new_values as $field => $value)
                                                    <li>
                                                        <strong>{{ $field }}:</strong> 
                                                        @if(in_array($field, ['created_by_id', 'penanggung_jawab_id']))
                                                            {{ $usersMap[$value] ?? $value }}
                                                        @else
                                                            {{ $value }}
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Belum ada riwayat perubahan data.</p>
                        @endforelse
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
