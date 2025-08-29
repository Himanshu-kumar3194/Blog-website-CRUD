@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Blog</h2>
    <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf 
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $blog->title }}" required>
        </div>

        <div class="mb-3">
            <label>Subtitle</label>
            <input type="text" name="subtitle" class="form-control" value="{{ $blog->subtitle }}">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ $blog->description }}</textarea>
        </div>

        <div class="mb-3">
            <label for="link" class="form-label">Blog Link</label>
            <input type="url" name="link" class="form-control" value="{{ old('link', $blog->link ?? '') }}">
        </div>

        <div class="mb-3">
            <label>Image</label><br>
            @if($blog->image)
                <img src="{{ asset('storage/'.$blog->image) }}" width="100"><br><br>
            @endif
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
