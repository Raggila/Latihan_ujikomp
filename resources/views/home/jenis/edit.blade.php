@extends('layouts.master')
@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Data Jenis</h3>
                </div>
                <div class="card-body">
                <form action="{{ route('jenis.update', $jenis->id) }}" method="POST">
                @csrf
                @method('PUT')


                <div class="mb-3">
                  <label for="name" class="form-label">Nama</label>
                  <input type="text" class="form-control" name="nama_jenis" id="nama_jenis" value="{{ $jenis->nama_jenis }}">
                  @error('nama_jenis')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
                  <br>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('jenis.index') }}" class="btn btn-warning">Kembali</a>
              </form>
                </div>
            </div>
        </div>
    </div>
    </section>

  </div>

@endsection
