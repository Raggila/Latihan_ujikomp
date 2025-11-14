@extends('layouts.master')
@section('content')

<div class="content-wrapper">
  <!-- Content Header -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Edit Data User</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Edit Supplier</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Form -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-header">
              <h3>Edit Supplier</h3>
            </div>
            <div class="card-body">
              <form action="{{ route('supplier.update', $supplier->id) }}" method="POST">
                @csrf
                @method('PUT')


                <div class="mb-3">
                  <label for="name" class="form-label">Nama</label>
                  <input type="text" class="form-control" name="name" id="name" value="{{ $supplier->name }}">
                  @error('name')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
                </div>

                <div class="mb-3">
                  <label for="alamat" class="form-label">Alamat</label>
                  <input type="alamat" class="form-control" name="alamat" id="alamat" value="{{ $supplier->alamat }}">
                  @error('alamat')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
                </div>
                <div class="mb-3">
                  <label for="notelp" class="form-label">No Telp</label>
                  <input type="number" class="form-control" name="notelp" id="notelp" value="{{ $supplier->notelp }}">
                  @error('notelp')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
                </div>



                <button type="submit" class="btn btn-primary">Simpan</button>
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
