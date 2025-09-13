@extends('layouts.app')

@section('content')
  <h2>Create Post</h2>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('posts.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Body</label>
      <textarea name="body" class="form-control" rows="6" required>{{ old('body') }}</textarea>
    </div>

    <button class="btn btn-primary">Save</button>
    <a href="{{ route('posts.index') }}" class="btn btn-link">Cancel</a>
  </form>
@endsection
