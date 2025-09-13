@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Posts</h1>

        {{-- Success message --}}
        @if ($message = Session::get('success'))
            <div style="color: green; margin-bottom: 15px;">
                {{ $message }}
            </div>
        @endif

        <a href="{{ route('posts.create') }}">➕ Create New Post</a>

        <table border="1" cellpadding="10" cellspacing="0" style="margin-top: 20px; width: 100%;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Body</th>
                    <th width="200px">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        <td>{{ $post->id }}</td>
                        <td>{{ $post->title }}</td>
                        <td>{{ Str::limit($post->body, 50) }}</td>
                        <td>
                            <a href="{{ route('posts.show', $post->id) }}">Show</a> |
                            <a href="{{ route('posts.edit', $post->id) }}">Edit</a> |
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination links --}}
        <div style="margin-top: 20px;">
            {{ $posts->links() }}
        </div>
    </div>
@endsection
