@extends('layouts.app')

@section('content')
<h2>Daftar Gambar</h2>
<a href="{{ route('images.create') }}" class="btn btn-primary">Upload Gambar</a>

<table class="table mt-3">
    <tr>
        <th>No</th>
        <th>Preview</th>
        <th>Aksi</th>
    </tr>

    @foreach ($images as $img)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td><img src="{{ asset('storage/'.$img->nama_file) }}" width="100"></td>
            <td>
                <a href="{{ route('images.show', $img->id) }}" class="btn btn-info">Detail</a>
                <a href="{{ route('images.edit', $img->id) }}" class="btn btn-warning">Edit</a>

                <form action="{{ route('images.destroy', $img->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach

</table>
@endsection
