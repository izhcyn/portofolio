@extends('admin')
@section('content')
<h2>Edit Sertifikat</h2>
<form action="{{ route('admin.certificates.update', $certificate->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Gambar</label>
        <input type="file" name="image" class="form-control">
        <img src="{{ asset($certificate->image) }}" width="100" class="mt-2">
    </div>
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" class="form-control" value="{{ $certificate->title }}" required>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection
