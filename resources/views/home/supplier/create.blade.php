@extends('layouts.master')
@section('content')

<div class="content-wrapper">
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Dashboard</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- User Table -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Tambah Supplier

              </h3>
            </div>
            <div class="card-body">
             <form action="{{ route('supplier.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="" class="form-label">Nama</label>
                    <input type="text" class="form-control" name="name" id="" aria-describedby="helpId" placeholder="" value="{{ old('name') }}">
                </div>
                @error('name')
                <div class="alert alert-danger mt-2">{{$message}}</div>
                @enderror
                <div class="mb-3">
                    <label for="" class="form-label">Alamat</label>
                    <input type="alamat" class="form-control" name="alamat" id="" aria-describedby="helpId" placeholder="" value="{{ old('alamat') }}">
                </div>
                @error('alamat')
                <div class="alert alert-danger mt-2">{{$message}}</div>
                @enderror

                <div class="mb-3">
                    <label for="" class="form-label">No Telp</label>
                    <input type="number" class="form-control" name="notelp" id="" aria-describedby="helpId" placeholder="" />
                </div>
                @error('notelp')
                <div class="alert alert-danger mt-2">{{$message}}</div>
                @enderror
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('supplier.index') }}" class="btn btn-warning">Kembali</a>
             </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

@endsection
