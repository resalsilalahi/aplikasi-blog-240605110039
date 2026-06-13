<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Penulis extends Model {
    protected $table = 'penulis'; // Membidik nama tabel fisik asli di db_blog
    public $timestamps = false; //
    protected $fillable = ['nama_depan', 'nama_belakang', 'user_name', 'password', 'foto']; //
    protected $hidden = ['password']; // Menyembunyikan password saat data dikonversi ke array/JSON

    public function artikel() {
        return $this->hasMany(Artikel::class, 'id_penulis'); // Relasi: Satu penulis memiliki banyak artikel
    }
}