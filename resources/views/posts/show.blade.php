<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Post</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">

    <div class="card mb-4">
        <div class="card-body">
            <h2>{{ $post->title }}</h2>
            <p class="text-muted">
                By <b>{{ $post->user->name }}</b>
                • {{ $post->created_at->format('d M Y - h:i A') }}
            </p>
            <p>{{ $post->body }}</p>
        </div>
    </div>

    <h3>Comments</h3>

    @foreach($post->comments as $c)
        <div class="alert alert-secondary">{{ $c->body }}</div>
    @endforeach

    <form method="POST" action="{{ route('comments.store') }}" class="mt-4">
        @csrf

        <div class="mb-3">
            <label class="form-label">Add Comment</label>
            <textarea name="body" class="form-control"></textarea>
        </div>

        <input type="hidden" name="commentable_id" value="{{ $post->id }}">
        <input type="hidden" name="commentable_type" value="App\Models\Post">

        <button class="btn btn-success">Add Comment</button>
        <a href="{{ route('posts.index') }}" class="btn btn-dark ms-2">Back</a>
    </form>
</div>

</body>
</html>
