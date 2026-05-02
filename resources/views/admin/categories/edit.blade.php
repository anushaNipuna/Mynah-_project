@extends('admin.layout')

@section('admin-title', 'Edit Category')

@section('admin-content')
    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="admin-form-card">
        @csrf
        @method('PUT')

        <div class="admin-form-header">
            <h4 class="mb-1">Edit Category #{{ $category->id }}</h4>
            <p class="text-muted mb-0">Update category name or replace the display image.</p>
        </div>

        <div class="admin-form-body">
            <div class="row">
                <div class="col-lg-7">
                    <div class="form-group">
                        <label for="name">Category Name</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="form-group">
                        <label for="image">Category Image</label>
                        <div class="admin-upload-box">
                            <input type="file" name="image" id="image" class="form-control-file @error('image') is-invalid @enderror" accept="image/*">
                            <small class="text-muted d-block mt-2">Leave empty to keep existing image.</small>
                        </div>
                        @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        @if($category->image)
                            <div class="mt-3">
                                <img src="{{ asset('img/' . $category->image) }}" alt="{{ $category->name }}" class="admin-preview-img">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-form-actions">
            <button type="submit" class="btn btn-primary">Update Category</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
