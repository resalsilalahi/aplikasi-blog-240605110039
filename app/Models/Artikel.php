<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model {
    protected $table = 'artikel'; // Membidik nama tabel fisik asli di db_blog
    public $timestamps = false; //
    protected $fillable = ['id_penulis', 'id_kategori', 'judul', 'isi', 'gambar', 'hari_tanggal']; //

    public function penulis() {
        return $this->belongsTo(Penulis::class, 'id_penulis'); // Relasi: Setiap artikel dimiliki oleh satu penulis
    }
    public function kategori() {
        return $this->belongsTo(KategoriArtikel::class, 'id_kategori'); // Relasi: Setiap artikel termasuk dalam satu kategori
    }
}