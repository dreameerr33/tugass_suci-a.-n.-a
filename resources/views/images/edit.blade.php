@extends('layouts.app')

@section('content')
<h2>Edit Gambar</h2>

<form action="{{ route('images.update', $image->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <p>Gambar Saat Ini:</p>
    <img src="{{ asset('storage/'.$image->nama_file) }}" width="200">

    <br><br>

    <label>Ganti Gambar:</label>
    <input type="file" name="gambar" class="form-control">

    @error('gambar')
        <span class="text-danger">{{ $message }}</span>
    @enderror

    <button class="btn btn-primary mt-3">Update</button>
</form>
@endsection
