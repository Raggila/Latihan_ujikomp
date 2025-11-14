@extends('layouts.master')

@section('content')
    <div class="content-wrapper">
        <section class="content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3>Data Produk</h3>
                            <a class="btn btn-primary" href="{{ route('produk.create') }}">Tambah Produk</a>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered table-striped text-center align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Produk</th>
                                        <th>Jenis</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Diskon</th>
                                        <th>Harga Setelah Diskon</th>
                                        <th>Gambar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($produk as $p)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $p->nama_produk }}</td>
                                            <td>{{ $p->jenis->nama_jenis ?? '-' }}</td>
                                            <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                            <td>{{ $p->stok }}</td>
                                            <td>{{ $p->diskon ? $p->diskon . '%' : '-' }}</td>
                                            <td>
                                                @php
                                                    $harga_diskon = $p->diskon
                                                        ? $p->harga - ($p->harga * $p->diskon) / 100
                                                        : $p->harga;
                                                @endphp
                                                Rp {{ number_format($harga_diskon, 0, ',', '.') }}
                                            </td>
                                            <td>
                                            @empty($p->gambar)
                                                <img src="{{ url('image/NoPhoto.jpg') }}" alt="" class="rounded"
                                                    style="width: 100%; max-width: 100px; height: auto">
                                            @else
                                                <img src="{{ url('image') }}/{{ $p->gambar }}" alt=""
                                                    class="rounded" style="width: 100%; max-width: 100px; height: auto">
                                            @endempty
                                        </td>

                                        <td>
                                            <a href="{{ route('produk.edit', $p->id) }}"
                                                class="btn btn-sm btn-warning mb-1">
                                                Edit
                                            </a>

                                            <!-- Tombol Modal Hapus -->
                                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                                                data-target="#hapusModal{{ $p->id }}">
                                                Hapus
                                            </button>

                                            <!-- Modal Konfirmasi Hapus -->
                                            <div class="modal fade" id="hapusModal{{ $p->id }}" tabindex="-1"
                                                role="dialog" aria-labelledby="hapusLabel{{ $p->id }}"
                                                aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="hapusLabel{{ $p->id }}">
                                                                Konfirmasi Hapus</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body text-start">
                                                            Apakah Anda yakin ingin menghapus produk
                                                            "<strong>{{ $p->nama_produk }}</strong>"?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Batal</button>
                                                            <form action="{{ route('produk.destroy', $p->id) }}"
                                                                method="POST" style="display:inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-danger">Hapus</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">Belum ada data produk</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{-- Pagination (jika pakai paginate()) --}}
                        @if (method_exists($produk, 'links'))
                            <div class="mt-3 d-flex justify-content-center">
                                {{ $produk->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
