@extends('articles.layouts')

@section('content')

<h3 class="mb-3">Article Details</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <p><strong>Title:</strong> {{ $article->title }}</p>
        <p><strong>Content:</strong></p>
        <p class="text-muted">{{ $article->content }}</p>
    </div>
</div>

<a href="{{ route('articles.index') }}" class="btn btn-secondary mt-3">Back</a>

@endsection
