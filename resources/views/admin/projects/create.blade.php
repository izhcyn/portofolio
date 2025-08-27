@extends('admin')
@section('content')
<h2>Tambah Project</h2>
<form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Gambar</label>
        <input type="file" name="image" class="form-control">
    </div>
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
        <label>Link Figma</label>
        <input type="text" name="figma_link" class="form-control">
    </div>
    <div class="mb-3">
        <label>Link Github</label>
        <input type="text" name="github_link" class="form-control">
    </div>
    <div class="mb-3">
        <label>Link Web</label>
        <input type="text" name="web_link" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
</form>
@endsection
