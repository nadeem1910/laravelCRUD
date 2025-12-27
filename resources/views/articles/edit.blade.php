@extends('articles.layouts')

@section('content')

<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="pull-left">
                <h2>Edit Article</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary px-4" href="{{ route('articles.index') }}"> Back</a>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('articles.update',$article->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <strong>Title:</strong>
                <input type="text" name="title" value="{{ $article->title }}" class="form-control" placeholder="Title">
                @error('title')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <strong>Content:</strong>
                    <textarea name="content" class="form-control" style="height: 150px" placeholder="Write your Content">
                        {{ $article->content }}
                    </textarea>
                    @error('content')
                        <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="form-group">
                <strong>Image:</strong>
                <input type="file" name="image" class="form-control" placeholder="Image">
                @error('image')
                    <div class="alert alert-danger mt-1 mb-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-12 text-center">
                <button type="submit" class="btn btn-dark mt-2 px-4">Submit</button>
            </div>
            </form>
        </div>
    </div>
</div>

@endsection