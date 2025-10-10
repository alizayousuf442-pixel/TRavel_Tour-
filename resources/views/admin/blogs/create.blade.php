@extends('admin.master')
@section('content')
<div class="container mt-4">
    <h1>Create New Blog</h1>
    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Excerpt</label>
            <textarea name="excerpt" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="8" required></textarea>
        </div>

        <div class="mb-3">
            <label>Slug</label>
            <input type="text" name="slug" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <input type="text" name="category" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Author Name</label>
            <input type="text" name="author_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Blog Image</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <button class="btn btn-success">Create Blog</button>
    </form>
</div>
@endsection
