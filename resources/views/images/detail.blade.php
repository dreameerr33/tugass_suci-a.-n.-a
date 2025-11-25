@extends('layouts.app')

@section('content')
<h2>Detail Gambar</h2>

<img src="{{ asset('storage/'.$image->nama_file) }}" width="300">

<br><br>
<a href="{{ route('images.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
