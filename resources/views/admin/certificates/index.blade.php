@extends('admin')
@section('content')
<h2>Daftar Sertifikat</h2>
<a href="{{ route('admin.certificates.create') }}" class="btn btn-primary">Tambah Sertifikat</a>
<table class="table">
    <thead>
        <tr>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($certificates as $certificate)
        <tr>
            <td><img src="{{ asset($certificate->image) }}" width="80"></td>
            <td>{{ $certificate->title }}</td>
            <td>
                <a href="{{ route('admin.certificates.edit', $certificate->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('admin.certificates.destroy', $certificate->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
