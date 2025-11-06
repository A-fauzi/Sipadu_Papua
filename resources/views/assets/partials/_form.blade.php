<div class="space-y-4">
    <div>
        <x-input-label for="nama_barang" :value="__('Nama Barang')" />
        <x-text-input id="nama_barang" class="block mt-1 w-full" type="text" name="nama_barang" :value="old('nama_barang', $asset->nama_barang ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('nama_barang')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="kode_barang" :value="__('Kode Barang (Wajib & Unik)')" />
        <x-text-input id="kode_barang" class="block mt-1 w-full" type="text" name="kode_barang" :value="old('kode_barang', $asset->kode_barang ?? '')" required />
        <x-input-error :messages="$errors->get('kode_barang')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="kategori_aset" :value="__('Kategori Aset')" />
        <select id="kategori_aset" name="kategori_aset" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
            @php $kategori = $asset->kategori_aset ?? ''; @endphp
            <option value="">-- Pilih Kategori --</option>
            <option value="Tanah" @selected(old('kategori_aset', $kategori) == 'Tanah')>Tanah</option>
            <option value="Gedung & Bangunan" @selected(old('kategori_aset', $kategori) == 'Gedung & Bangunan')>Gedung & Bangunan</option>
            <option value="Peralatan & Mesin" @selected(old('kategori_aset', $kategori) == 'Peralatan & Mesin')>Peralatan & Mesin</option>
            <option value="Kendaraan Dinas" @selected(old('kategori_aset', $kategori) == 'Kendaraan Dinas')>Kendaraan Dinas</option>
            <option value="Aset Tak Berwujud" @selected(old('kategori_aset', $kategori) == 'Aset Tak Berwujud')>Aset Tak Berwujud</option>
            <option value="Lainnya" @selected(old('kategori_aset', $kategori) == 'Lainnya')>Lainnya</option>
        </select>
        <x-input-error :messages="$errors->get('kategori_aset')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="lokasi" :value="__('Lokasi Aset')" />
        <textarea id="lokasi" name="lokasi" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('lokasi', $asset->lokasi ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('lokasi')" class="mt-2" />
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <x-input-label for="nilai_perolehan" :value="__('Nilai Perolehan (Rp)')" />
            <x-text-input id="nilai_perolehan" class="block mt-1 w-full" type="number" name="nilai_perolehan" :value="old('nilai_perolehan', $asset->nilai_perolehan ?? 0)" required />
            <x-input-error :messages="$errors->get('nilai_perolehan')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="tahun_pengadaan" :value="__('Tahun Pengadaan (YYYY)')" />
            <x-text-input id="tahun_pengadaan" class="block mt-1 w-full" type="number" name="tahun_pengadaan" :value="old('tahun_pengadaan', $asset->tahun_pengadaan ?? date('Y'))" required />
            <x-input-error :messages="$errors->get('tahun_pengadaan')" class="mt-2" />
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <x-input-label for="kondisi" :value="__('Kondisi Aset')" />
            <select id="kondisi" name="kondisi" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                @php $kondisi = $asset->kondisi ?? 'Baik'; @endphp
                <option value="Baik" @selected(old('kondisi', $kondisi) == 'Baik')>Baik</option>
                <option value="Rusak Ringan" @selected(old('kondisi', $kondisi) == 'Rusak Ringan')>Rusak Ringan</option>
                <option value="Rusak Berat" @selected(old('kondisi', $kondisi) == 'Rusak Berat')>Rusak Berat</option>
            </select>
            <x-input-error :messages="$errors->get('kondisi')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="status_penggunaan" :value="__('Status Penggunaan')" />
            <select id="status_penggunaan" name="status_penggunaan" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                @php $status = $asset->status_penggunaan ?? 'Digunakan'; @endphp
                <option value="Digunakan" @selected(old('status_penggunaan', $status) == 'Digunakan')>Digunakan</option>
                <option value="Tidak Digunakan" @selected(old('status_penggunaan', $status) == 'Tidak Digunakan')>Tidak Digunakan</option>
                <option value="Dipinjamkan" @selected(old('status_penggunaan', $status) == 'Dipinjamkan')>Dipinjamkan</option>
            </select>
            <x-input-error :messages="$errors->get('status_penggunaan')" class="mt-2" />
        </div>
    </div>
    <div>
        <x-input-label for="penanggung_jawab_id" :value="__('Penanggung Jawab')" />
        <select id="penanggung_jawab_id" name="penanggung_jawab_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
            <option value="">-- Tidak Ada --</option>
            @php $pj = $asset->penanggung_jawab_id ?? ''; @endphp
            @foreach($users as $user)
                <option value="{{ $user->id }}" @selected(old('penanggung_jawab_id', $pj) == $user->id)>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('penanggung_jawab_id')" class="mt-2" />
    </div>
</div>
