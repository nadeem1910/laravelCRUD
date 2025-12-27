@extends('articles.layouts')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Articles</h3>
    <a href="{{ route('articles.create') }}" class="btn btn-primary">
        + Create Article
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="thead-light">
                <tr>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Image</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($articles as $article)
                    <tr>
                        <td>{{ $article->title }}</td>

                        <td class="text-muted">
                            {{ \Illuminate\Support\Str::limit($article->content, 60) }}
                        </td>

                        <td>
                            @if($article->image)
                                <img src="/images/{{ $article->image }}"
                                     class="img-thumbnail"
                                     style="width: 80px">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <a href="{{ route('articles.edit', $article->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a href="{{ route('articles.show', $article->id) }}"
                               class="btn btn-info btn-sm">
                                Show
                            </a>

                            <form action="{{ route('articles.destroy', $article->id) }}"
                                  method="POST"
                                  class="d-inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
