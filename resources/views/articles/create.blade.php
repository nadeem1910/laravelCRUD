@extends('articles.layouts')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Add New Article</h3>
    <a class="btn btn-primary" href="{{ route('articles.index') }}">Back</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <strong>Title</strong>
                <input type="text" name="title"
                       value="{{ old('title') }}"
                       class="form-control">
            </div>

            <div class="form-group">
                <strong>Content</strong>
                <textarea name="content" class="form-control" rows="5">{{ old('content') }}</textarea>
            </div>

            <div class="form-group">
                <strong>Image</strong>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="text-center">
                <button class="btn btn-dark px-4">Submit</button>
            </div>
        </form>
    </div>
</div>

@endsection
