<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\KategoriArtikel;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // 1. Tampilan Halaman Utama Pengunjung (Maksimal 5 Artikel Terbaru)
    public function index()
    {
        // Menarik data artikel dengan relasi penulis & kategori (Eager Loading)
        $artikel = Artikel::with(['penulis', 'kategori'])->orderBy('id', 'desc')->take(5)->get();
        $kategori = KategoriArtikel::orderBy('nama_kategori', 'asc')->get();
        
        return view('publik.index', compact('artikel', 'kategori'));
    }

    // 2. Menyaring Artikel Berdasarkan Kategori yang Diklik
    public function kategori($id)
    {
        $artikel = Artikel::with(['penulis', 'kategori'])->where('id_kategori', $id)->orderBy('id', 'desc')->get();
        $kategori = KategoriArtikel::orderBy('nama_kategori', 'asc')->get();
        $kategori_aktif = KategoriArtikel::find($id);

        return view('publik.index', compact('artikel', 'kategori', 'kategori_aktif'));
    }

    // 3. Tampilan Halaman Detail Artikel Publik
    public function detail($id)
    {
        $artikel = Artikel::with(['penulis', 'kategori'])->findOrFail($id);
        
        // Ambil 5 artikel terkait dari kategori yang sama, kecualikan artikel yang sedang dibaca
        $artikel_terkait = Artikel::where('id_kategori', $artikel->id_kategori)
                                  ->where('id', '!=', $id)
                                  ->orderBy('id', 'desc')
                                  ->take(5)
                                  ->get();

        return view('publik.detail', compact('artikel', 'artikel_terkait'));
    }
}