@extends('layouts.master')

@section('content')
    <div class="content-wrapper">
        <section class="content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3>Data Jenis</h3>
                            <a class="btn btn-primary" href="{{ route('jenis.create') }}">Tambah Jenis</a>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered table-striped">
                                <thead class="table-primary">
                                    <tr>
                                        <th>#</th>
                                        <th>Nama</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($jenis as $j)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $j->nama_jenis }}</td>
                                            <td>
                                                <!-- Tombol Edit -->
                                                <a href="{{ route('jenis.edit', $j->id) }}"
                                                    class="btn btn-sm btn-warning">Edit</a>

                                                <!-- Tombol untuk membuka modal Hapus -->
                                                <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                                    data-target="#hapusModal{{ $j->id }}">Hapus</button>

                                                <!-- Modal Konfirmasi Hapus -->
                                                <div class="modal fade" id="hapusModal{{ $j->id }}" tabindex="-1"
                                                    role="dialog" aria-labelledby="hapusLabel{{ $j->id }}"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="hapusLabel{{ $j->id }}">
                                                                    Konfirmasi Hapus</h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                Apakah Anda yakin ingin menghapus jenis
                                                                "<strong>{{ $j->nama_jenis }}</strong>"?
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-dismiss="modal">Tutup</button>
                                                                <form action="{{ route('jenis.destroy', $j->id) }}"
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
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
