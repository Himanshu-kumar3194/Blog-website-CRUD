@extends('layouts.app') <!-- tumhare dashboard ka layout hoga -->

@section('content')
<div class="container">
    <h2>All Blogs</h2>
    <a href="{{ route('blogs.create') }}" class="btn btn-primary">Add Blog</a>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <table class="table mt-3 align-middle">
    <thead>
        <tr>
            <th>Title</th>
            <th>Subtitle</th>
            <th>Image</th>
            <th>Link</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($blogs as $blog)
        <tr>
            <td>{{ $blog->title }}</td>
            <td>{{ $blog->subtitle }}</td>
            <td>
                @if($blog->image)
                    <img src="{{ asset('storage/'.$blog->image) }}" width="80">
                @endif
            </td>
            <td>
                @if($blog->link)
                    <a href="{{ $blog->link }}" target="_blank" class="d-block">Visit</a>
                    <small class="text-muted d-block">{{ $blog->link }}</small> <!-- ✅ URL niche -->
                @else
                    N/A
                @endif
            </td>
            <td>
                <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" style="display:inline-block;">
                    @csrf 
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>


    {{ $blogs->links() }}
</div>
@endsection
