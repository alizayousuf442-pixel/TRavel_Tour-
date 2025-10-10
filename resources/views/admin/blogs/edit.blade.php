@extends('admin.master')
@section('content')
<div class="container mt-4">
    <h1>Edit Blog</h1>
    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $blog->title }}" required>
        </div>

        <div class="mb-3">
            <label>Excerpt</label>
            <textarea name="excerpt" class="form-control" required>{{ $blog->excerpt }}</textarea>
        </div>

        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="8" required>{{ $blog->content }}</textarea>
        </div>

        <div class="mb-3">
            <label>Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ $blog->slug }}" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <input type="text" name="category" class="form-control" value="{{ $blog->category }}" required>
        </div>

        <div class="mb-3">
            <label>Author Name</label>
            <input type="text" name="author_name" class="form-control" value="{{ $blog->author_name }}" required>
        </div>

        <div class="mb-3">
            <label>Blog Image</label>
            <input type="file" name="image" class="form-control">
            <img src="{{ asset($blog->image) }}" width="150" class="mt-2">
        </div>

        <button class="btn btn-success">Update Blog</button>
    </form>
</div>
@endsection
