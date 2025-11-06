<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // <-- Import
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // <-- Import

class AssetDocumentController extends Controller
{
    use AuthorizesRequests; // <-- Gunakan trait

    /**
     * Simpan file dokumen baru.
     */
    public function store(Request $request, Asset $asset)
    {
        // Otorisasi: Hanya user yg boleh 'update' aset ini yg boleh upload
        $this->authorize('update', $asset);

        // Validasi file (Sesuai backlog Poin 3.✅)
        $validated = $request->validate([
            'jenis_dokumen' => 'required|string|max:100',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,docx|max:10240', // Max 10MB
        ]);

        // 1. Simpan file ke storage
        // Ini akan menyimpan di: storage/app/public/dokumen_aset/namafileunik.pdf
        $path = $request->file('file')->store('dokumen_aset', 'public');

        // 2. Simpan record ke database
        $asset->documents()->create([
            'jenis_dokumen' => $validated['jenis_dokumen'],
            'path_file' => $path,
            'nama_file_original' => $request->file('file')->getClientOriginalName(),
            'mime_type' => $request->file('file')->getMimeType(),
            'uploaded_by_id' => auth()->id(),
        ]);

        return back()->with('success', 'Dokumen berhasil diunggah.');
    }

    /**
     * Hapus file dokumen. (Sesuai backlog Poin 3.◻️)
     */
    public function destroy(Document $document)
    {
        // Otorisasi: Hanya user yg boleh 'update' aset induknya yg boleh hapus
        $this->authorize('update', $document->asset);

        // 1. Hapus file fisik dari storage
        Storage::disk('public')->delete($document->path_file);

        // 2. Hapus record dari database
        $document->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
    
    public function show(Asset $asset)
    {
        // Load relasi agar bisa ditampilkan di view
        $asset->load('createdBy', 'penanggungJawab', 'documents.uploadedBy');
    
        return view('assets.show', compact('asset'));
    }

}
