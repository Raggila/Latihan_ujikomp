@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center text-primary">Produk Kami</h2>
    <div class="row">
        @forelse ($produk as $p)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-lg rounded-3 overflow-hidden border-0">
                    @if ($p->gambar)
                        <img src="{{ asset('storage/' . $p->gambar) }}" class="card-img-top" alt="{{ $p->nama_produk }}" style="height:200px; object-fit:cover;">
                    @else
                        <img src="https://via.placeholder.com/200x200?text=No+Image" class="card-img-top" alt="No Image">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $p->nama_produk }}</h5>
                        <p class="card-text text-muted">{{ $p->jenis->nama_jenis ?? '-' }}</p>

                        {{-- Harga dan diskon --}}
                        @if ($p->diskon && $p->diskon > 0)
                            @php
                                $hargaSetelahDiskon = $p->harga - ($p->harga * $p->diskon / 100);
                            @endphp
                            <p class="card-text mb-1 text-muted small text-decoration-line-through">
                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                            </p>
                            <p class="card-text fw-bold text-success fs-5 mb-1">
                                Rp {{ number_format($hargaSetelahDiskon, 0, ',', '.') }}
                            </p>
                            <span class="badge bg-danger text-white mb-2">Diskon {{ $p->diskon }}%</span>
                        @else
                            <p class="card-text fw-bold text-success fs-5 mb-1">
                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                            </p>
                        @endif
                        
                        <p class="card-text">Stok: <strong>{{ $p->stok }}</strong></p>

                        <div class="mt-auto">
                            <a href="#" class="btn btn-primary w-100">Beli Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada produk tersedia.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

@section('styles')
<style>
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }

    .card-img-top {
        transition: transform 0.3s ease;
    }

    .card-img-top:hover {
        transform: scale(1.1);
    }

    .text-decoration-line-through {
        text-decoration: line-through;
        font-size: 0.9rem; /* kecilkan sedikit harga lama */
        opacity: 0.7;
    }

    .fs-5 {
        font-size: 1.1rem;
    }
</style>
@endsection
