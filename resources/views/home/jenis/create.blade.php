@extends('layouts.master')

@section('content')
    <div class="content-wrapper">
        <section class="content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h3>Jenis</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('jenis.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="nama_jenis" class="form-label">Nama</label>
                                    <input type="text" class="form-control" name="nama_jenis" id="nama_jenis"
                                        value="{{ old('nama_jenis') }}" placeholder="" aria-describedby="helpId">
                                </div>

                                @error('nama_jenis')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror

                                <button class="btn btn-primary" type="submit">Simpan</button>
                                <a href="{{ route('jenis.index') }}" class="btn btn-warning">Kembali</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
