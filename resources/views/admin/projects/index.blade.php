@extends('admin')
@section('content')
<h2>Daftar Projects</h2>
<a href="{{ route('admin.projects.create') }}" class="btn btn-primary">Tambah Project</a>
<table class="table">
    <thead>
        <tr>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Link Figma</th>
            <th>Link Github</th>
            <th>Link Web</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($projects as $project)
        <tr>
            <td><img src="{{ asset('storage/' . $project->image) }}" width="80"></td>
            <td>{{ $project->title }}</td>
            <td>{{ $project->description }}</td>
            <td><a href="{{ $project->figma_link }}" target="_blank">Figma</a></td>
            <td><a href="{{ $project->github_link }}" target="_blank">Github</a></td>
            <td><a href="{{ $project->web_link }}" target="_blank">Web</a></td>
            <td>
                <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" style="display:inline;">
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
