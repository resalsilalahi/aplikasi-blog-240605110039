@extends('layouts.publik') {{-- Warisi susunan dari layout induk publik --}}

@section('title', 'Beranda Pengunjung')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        @if(isset($kategori_aktif))
            <div class="alert alert-info border-0 shadow-sm mb-4">
                Menampilkan artikel dalam kategori: <b>{{ $kategori_aktif->nama_kategori }}</b>
            </div>
        @endif

        @forelse($artikel as $item)
            <div class="card card-custom mb-4">
                <img src="http://localhost/blog/uploads_artikel/{{ $item->gambar }}" class="card-img-top" style="height: 320px; object-fit: cover;" alt="Gambar Artikel">
                
                <div class="card-body p-4">
                    <span class="badge badge-custom mb-3">{{ $item->kategori->nama_kategori }}</span>
                    <h2 class="h4 mb-2 fw-bold" style="color: #2c3e50;">{{ $item->judul }}</h2>
                    
                    <div class="text-muted small mb-3">
                        Oleh <span class="fw-semibold">{{ $item->penulis->nama_depan }} {{ $item->penulis->nama_belakang }}</span> &bull; {{ $item->hari_tanggal }}
                    </div>
                    
                    <p class="text-secondary mb-4" style="text-align: justify; line-height: 1.6;">
                        {{ Str::limit(strip_tags($item->isi), 180, '...') }}
                    </p>
                    
                    <a href="{{ route('blog.detail', $item->id) }}" class="btn btn-success btn-sm px-3 py-2 rounded-pill fw-semibold">
                        Baca Selengkapnya &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="card card-custom p-5 text-center text-muted">
                Belum ada artikel yang diterbitkan untuk saat ini.
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card card-custom p-4">
            <h3 class="h6 fw-bold text-uppercase border-bottom pb-2 mb-3" style="color: #2c3e50; letter-spacing: 0.05em;">Kategori Artikel</h3>
            <div class="list-group list-group-flush">
                <a href="{{ route('blog.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-2 border-0 {{ !isset($kategori_aktif) ? 'text-primary fw-bold' : 'text-secondary' }}">
                    <span>Semua Artikel</span>
                </a>
                @foreach($kategori as $kat)
                    <a href="{{ route('blog.kategori', $kat->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-2 border-0 {{ isset($kategori_aktif) && $kategori_aktif->id == $kat->id ? 'text-primary fw-bold' : 'text-secondary' }}">
                        <span>{{ $kat->nama_kategori }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection