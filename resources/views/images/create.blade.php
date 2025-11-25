@extends('layouts.app')

@section('content')
<h2>Upload Gambar</h2>

<form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Upload Foto:</label>
    <input type="file" name="gambar" class="form-control">

    @error('gambar')
        <span class="text-danger">{{ $message }}</span>
    @enderror

    <button class="btn btn-success mt-3">Simpan</button>
</form>

@endsection
