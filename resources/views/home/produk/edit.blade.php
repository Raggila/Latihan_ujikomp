@extends('layouts.master')

@section('content')
    <div class="content-wrapper">
        <section class="content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h3>Edit Data Produk</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('produk.update', $produk->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                {{-- Jenis Produk --}}
                                <div class="form-group mb-3">
                                    <label for="jenis_id">Jenis Produk</label>
                                    <select name="jenis_id" id="jenis_id"
                                        class="form-control @error('jenis_id') is-invalid @enderror">
                                        <option value="">-- Pilih Jenis Produk --</option>
                                        @foreach ($jenis as $j)
                                            <option value="{{ $j->id }}"
                                                {{ old('jenis_id', $produk->jenis_id) == $j->id ? 'selected' : '' }}>
                                                {{ $j->nama_jenis }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('jenis_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Nama Produk --}}
                                <div class="form-group mb-3">
                                    <label for="nama_produk">Nama Produk</label>
                                    <input type="text" name="nama_produk" id="nama_produk"
                                        class="form-control @error('nama_produk') is-invalid @enderror"
                                        value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                                    @error('nama_produk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Harga --}}
                                <div class="form-group mb-3">
                                    <label for="harga">Harga</label>
                                    <input type="number" name="harga" id="harga"
                                        class="form-control @error('harga') is-invalid @enderror"
                                        value="{{ old('harga', $produk->harga) }}" required>
                                    @error('harga')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Stok --}}
                                <div class="form-group mb-3">
                                    <label for="stok">Stok</label>
                                    <input type="number" name="stok" id="stok"
                                        class="form-control @error('stok') is-invalid @enderror"
                                        value="{{ old('stok', $produk->stok) }}" required>
                                    @error('stok')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Diskon --}}
                                <div class="form-group mb-3">
                                    <label for="diskon">Diskon (%)</label>
                                    <input type="number" name="diskon" id="diskon"
                                        class="form-control @error('diskon') is-invalid @enderror"
                                        value="{{ old('diskon', $produk->diskon) }}" min="0" max="100">
                                    @error('diskon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    @if (isset($produk->gambar) && !empty($produk->gambar))
                                        <img src="{{ url('image/' . $produk->gambar) }}" alt="" class="rounded"
                                            style="width:100%; max-width: 100px; height: auto;">
                                    @else
                                        <img src="{{ url('image/NoPhoto.jpg') }}" alt="" class="rounded"
                                            style="width:100%; max-width: 100px; height: auto;">
                                    @endif
                                    <label for="gambar" class="form-label">Gambar</label>
                                    <input type="file" class="form-control" name="gambar" id="gambar"
                                        aria-describedby="helpId" placeholder="">
                                </div>

                                <button type="submit" class="btn btn-primary mt-3">Update Produk</button>
                                <a href="{{ route('produk.index') }}" class="btn btn-secondary mt-3">Batal</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
