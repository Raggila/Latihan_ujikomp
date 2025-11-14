@extends('layouts.master')
@section('content')

<div class="content-wrapper">
    <section class="content">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Data User</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.update', $user->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="" class="form-label">Name</label>
                            <input type="text" class="form-control" name="name" id=""aria-describedby="helpId" placeholder="" value="{{ $user->name }}" />
                    </div>
                    @error('name')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input type="text" class="form-control" name="email" id=""aria-describedby="helpId" placeholder="" value="{{ $user->email }}" />
                    </div>
                    @error('email')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                    <div class="mb-3">
                        <label for="" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" id=""aria-describedby="helpId" placeholder="" />
                    </div>
                    @error('password')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                    <button class="btn btn-primary" type="submit">Simpan</button>
                    <a class="btn btn-warning" href="{{ route('user.index') }}">Kembali ke Halaman User</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </section>

  </div>

@endsection
