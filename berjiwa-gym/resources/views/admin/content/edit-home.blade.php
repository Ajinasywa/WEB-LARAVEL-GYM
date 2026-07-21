@extends('admin.layouts.app')

@section('title', 'Edit Halaman Utama')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Edit Halaman Utama</h1>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.content.home') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <h5>Hero Section</h5>
                        <div class="mb-3">
                            <label for="hero_title" class="form-label">Judul Hero</label>
                            <input type="text" class="form-control" id="hero_title" name="hero_title" 
                                value="{{ old('hero_title', $content->data['hero']['title'] ?? '') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="hero_description" class="form-label">Deskripsi Hero</label>
                            <textarea class="form-control" id="hero_description" name="hero_description" rows="3" required>{{ old('hero_description', $content->data['hero']['description'] ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5>About Section</h5>
                        <div class="mb-3">
                            <label for="about_title" class="form-label">Judul About</label>
                            <input type="text" class="form-control" id="about_title" name="about_title" 
                                value="{{ old('about_title', $content->data['about']['title'] ?? '') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="about_description" class="form-label">Deskripsi About</label>
                            <textarea class="form-control" id="about_description" name="about_description" rows="5" required>{{ old('about_description', $content->data['about']['description'] ?? '') }}</textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 