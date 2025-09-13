@extends('layouts.app')

@section('content')
  <h1>{{ $post->title }}</h1>
  <p class="text-muted">{{ $post->created_at->format('M d, Y') }}</p>
  <div class="mb-4">{{ nl2br(e($post->body)) }}</div>
  <a href="{{ route('posts.edit', $post) }}" class="btn btn-secondary">Edit</a>
  <a href="{{ route('posts.index') }}" class="btn btn-link">Back</a>
@endsection
