<?php

namespace App\Livewire;

use App\Models\Asset;
use Livewire\Component;
use Livewire\WithPagination;

class SearchAssets extends Component
{
    use WithPagination;

    // Properti yang terikat dengan input pencarian
    public $search = '';

    // Reset paginasi saat pencarian berubah
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Asset::query();

        // Menerapkan filter pencarian
        if ($this->search) {
            $query->where(function($q) {
                // Mencari berdasarkan nama barang ATAU kode barang
                $q->where('nama_barang', 'like', '%' . $this->search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $this->search . '%');
            });
        }
        
        // Mengambil data dengan paginasi
        $assets = $query->latest()->paginate(10);

        return view('livewire.search-assets', [
            'assets' => $assets,
        ]);
    }
}
