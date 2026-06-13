<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class KategoriArtikel extends Model {
    protected $table = 'kategori_artikel'; // Membidik nama tabel fisik asli di db_blog
    public $timestamps = false; // Karena tabel db_blog kita tidak memiliki kolom created_at/updated_at
    protected $fillable = ['nama_kategori', 'keterangan']; //

    public function artikel() {
        return $this->hasMany(Artikel::class, 'id_kategori'); // Relasi: Satu kategori memiliki banyak artikel
    }
}