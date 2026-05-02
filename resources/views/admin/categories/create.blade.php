@extends('admin.layout')

@section('admin-title', 'Create Category')

@section('admin-content')
    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="admin-form-card">
        @csrf
        <div class="admin-form-header">
            <h4 class="mb-1">Create Category</h4>
            <p class="text-muted mb-0">Add a new product category with an optional display image.</p>
        </div>

        <div class="admin-form-body">
            <div class="row">
                <div class="col-lg-7">
                    <div class="form-group">
                        <label for="name">Category Name</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Example: Banaras Sarees" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="form-group">
                        <label for="image">Category Image</label>
                        <div class="admin-upload-box">
                            <input type="file" name="image" id="image" class="form-control-file @error('image') is-invalid @enderror" accept="image/*">
                            <small class="text-muted d-block mt-2">Upload JPG, PNG, or WEBP up to 2MB.</small>
                        </div>
                        @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-form-actions">
            <button type="submit" class="btn btn-primary">Save Category</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
