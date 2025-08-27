@extends('admin')
@section('content')
<h2>Edit Project</h2>
<form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Gambar</label>
        <input type="file" name="image" class="form-control">
        <img src="{{ asset($project->image) }}" width="100" class="mt-2">
    </div>
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" class="form-control" value="{{ $project->title }}" required>
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control" required>{{ $project->description }}</textarea>
    </div>
    <div class="mb-3">
        <label>Link Figma</label>
        <input type="text" name="figma_link" class="form-control" value="{{ $project->figma_link }}">
    </div>
    <div class="mb-3">
        <label>Link Github</label>
        <input type="text" name="github_link" class="form-control" value="{{ $project->github_link }}">
    </div>
    <div class="mb-3">
        <label>Link Web</label>
        <input type="text" name="web_link" class="form-control" value="{{ $project->web_link }}">
    </div>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection
