<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\User; // <-- TAMBAH
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // <-- TAMBAH
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // <-- TAMBAH
use App\Models\VerificationLog;

class AssetController extends Controller
{
    use AuthorizesRequests; // <-- TAMBAH

    // Terapkan Policy ke semua method
    public function __construct()
    {
        $this->authorizeResource(Asset::class, 'asset');
    }

    /**
     * Tampilkan daftar aset.
     */
    public function index(Request $request) // <-- 1. Tambahkan Request $request
    {
        // Ambil kata kunci pencarian dari URL (?search=...)
        $search = $request->input('search');

        // Mulai query
        $query = Asset::query();

        // 2. Terapkan filter pencarian jika ada
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', '%' . $search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $search . '%');
            });
        }
        
        // 3. Tambahkan relasi dan paginasi
        //    (Urutkan terbaru dan tampilkan 10 per halaman)
        $assets = $query->latest()->paginate(10);

        // 4. Kirim data ke view
        return view('assets.index', compact('assets'));
    }

    /**
     * Tampilkan form tambah aset. (Poin 2.◻️)
     */
    public function create()
    {
        // Ambil user untuk dropdown Penanggung Jawab
        $users = User::orderBy('name')->get();
        return view('assets.create', compact('users'));
    }

    /**
     * Simpan aset baru. (Poin 2.◻️)
     */
    public function store(Request $request)
    {
        // Validasi ketat
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => 'required|string|max:100|unique:assets,kode_barang',
            'kategori_aset' => 'required|string|max:100',
            'lokasi' => 'required|string',
            'nilai_perolehan' => 'required|numeric|min:0',
            'tahun_pengadaan' => 'required|integer|min:1900|max:'.date('Y'),
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'status_penggunaan' => 'required|in:Digunakan,Tidak Digunakan,Dipinjamkan',
            'penanggung_jawab_id' => 'nullable|uuid|exists:users,id',
        ]);

        // Auto-inject ID Operator yang sedang login
        $validated['created_by_id'] = auth()->id();
        
        $asset = Asset::create($validated);

        // Arahkan ke halaman detail (show) agar bisa langsung upload dokumen
        return redirect()->route('assets.show', $asset)
                         ->with('success', 'Aset baru berhasil ditambahkan. Silakan unggah dokumen.');
    }

    /**
     * Tampilkan detail aset.
     */
    public function show(Asset $asset)
    {
        // Kita akan lengkapi ini nanti di Poin 3 (Upload Dokumen)
        // Edit baris ini:
        $asset->load(
            'createdBy', 
            'penanggungJawab', 
            'documents.uploadedBy', 
            'verificationLogs.user',
            'audits.user' // <-- TAMBAHKAN INI
        );
        
        $usersMap = User::pluck('name', 'id');

        // Kirim $asset DAN $usersMap ke view
        return view('assets.show', compact('asset', 'usersMap'));
    }

    /**
     * Tampilkan form edit aset. (Poin 2.◻️)
     */
    public function edit(Asset $asset)
    {
        // Ambil user untuk dropdown Penanggung Jawab
        $users = User::orderBy('name')->get();
        return view('assets.edit', compact('asset', 'users'));
    }

    /**
     * Simpan perubahan aset. (Poin 2.◻️)
     */
    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => [
                'required', 'string', 'max:100',
                Rule::unique('assets')->ignore($asset->id), // Unik, kecuali diri sendiri
            ],
            'kategori_aset' => 'required|string|max:100',
            'lokasi' => 'required|string',
            'nilai_perolehan' => 'required|numeric|min:0',
            'tahun_pengadaan' => 'required|integer|min:1900|max:'.date('Y'),
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'status_penggunaan' => 'required|in:Digunakan,Tidak Digunakan,Dipinjamkan',
            'penanggung_jawab_id' => 'nullable|uuid|exists:users,id',
        ]);

        $asset->update($validated);

        return redirect()->route('assets.show', $asset)
                         ->with('success', 'Data aset berhasil diperbarui.');
    }

    /**
     * Hapus aset.
     */
    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route('assets.index')
                         ->with('success', 'Aset berhasil dihapus.');
    }
    
    /**
     * Method untuk memproses verifikasi aset (Poin 4.C)
     */
    public function verify(Request $request, Asset $asset)
    {
        // 1. Otorisasi (Poin 4.B)
        // Hanya Verifikator/Admin yang boleh
        $this->authorize('verify', $asset);

        // 2. Validasi
        $validated = $request->validate([
            'status_verifikasi' => 'required|in:Lengkap,Perlu Koreksi',
            'catatan' => 'nullable|string|required_if:status_verifikasi,Perlu Koreksi',
        ]);

        $statusSebelumnya = $asset->status_verifikasi;

        // 3. Update status Aset
        $asset->status_verifikasi = $validated['status_verifikasi'];
        $asset->save();

        // 4. Buat Log (Poin 4.A)
        VerificationLog::create([
            'asset_id' => $asset->id,
            'user_id' => auth()->id(),
            'status_sebelum' => $statusSebelumnya,
            'status_sesudah' => $validated['status_verifikasi'],
            'catatan' => $validated['catatan'],
        ]);

        // 5. Redirect kembali
        return back()->with('success', 'Status aset berhasil diperbarui.');
    }
}
