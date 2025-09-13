@extends('layouts.app')

@section('content')
  <h2>Edit Post</h2>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('posts.update', $post) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Body</label>
      <textarea name="body" class="form-control" rows="6" required>{{ old('body', $post->body) }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('posts.index') }}" class="btn btn-link">Cancel</a>
  </form>
@endsection
