<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} | TAU Blog</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #090e17;
            color: #f1f5f9;
            font-family: Arial, sans-serif;
            color-scheme: dark;
        }

        .container {
            width: 92%;
            max-width: 1000px;
            margin: auto;
        }

        .navbar {
            background: #090e17;
            border-bottom: 1px solid #243244;
            padding: 22px 0;
        }

        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .brand {
            color: #ffffff;
            font-size: 26px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand span {
            color: #34d399;
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .nav-links a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: #34d399;
        }

        .nav-links .nav-button {
            background: #10b981;
            color: #052e24;
            padding: 11px 20px;
            border-radius: 8px;
            font-weight: 800;
        }

        main {
            padding-top: 35px;
            padding-bottom: 50px;
        }

        .back-link {
            color: #34d399;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
        }

        .article-card {
            margin-top: 24px;
            background: #111c2d;
            border: 1px solid #243244;
            border-radius: 20px;
            overflow: hidden;
        }

        .article-header {
            padding: 50px 40px;
            background: radial-gradient(
                ellipse at top right,
                #065f46,
                transparent 75%
            ), #111c2d;
            border-bottom: 1px solid #243244;
        }

        .category {
            display: inline-block;
            background: #064e3b;
            color: #a7f3d0;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .article-header h1 {
            font-size: clamp(28px, 5vw, 48px);
            font-weight: 900;
            line-height: 1.2;
            margin: 24px 0;
            overflow-wrap: anywhere;
        }

        .author-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .avatar {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            background: #064e3b;
            color: #6ee7b7;
            border: 1px solid #10b981;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 19px;
        }

        .author-name {
            color: #f1f5f9;
            font-weight: 700;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .date {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 5px;
        }

        .article-body {
            padding: 40px;
            color: #cbd5e1;
            font-size: 17px;
            line-height: 1.9;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .comments-section {
            background: #111c2d;
            border: 1px solid #243244;
            border-radius: 20px;
            padding: 35px;
            margin-top: 30px;
        }

        .comments-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
        }

        .comments-heading h2 {
            font-size: 25px;
            font-weight: 800;
            margin: 0;
        }

        .comment-count {
            background: #064e3b;
            color: #6ee7b7;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 14px;
            font-weight: 700;
        }

        .comment-form {
            margin-bottom: 30px;
        }

        .comment-form label {
            display: block;
            margin-bottom: 10px;
            color: #cbd5e1;
            font-weight: 600;
        }

        .comment-form textarea {
            width: 100%;
            min-height: 120px;
            padding: 16px;
            background: #090e17;
            color: #f1f5f9;
            border: 1px solid #334155;
            border-radius: 12px;
            font-size: 15px;
            resize: vertical;
        }

        .comment-form textarea::placeholder {
            color: #94a3b8;
        }

        .comment-form textarea:focus {
            outline: 2px solid #10b981;
            outline-offset: 2px;
        }

        .submit-button {
            background: #10b981;
            color: #052e24;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 12px;
        }

        .submit-button:hover {
            background: #6ee7b7;
        }

        .comment {
            border-top: 1px solid #243244;
            padding: 24px 0;
        }

        .comment-header {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .comment-text {
            color: #cbd5e1;
            line-height: 1.7;
            margin: 16px 0;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .delete-button {
            color: #fca5a5;
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid #7f1d1d;
            padding: 7px 12px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
        }

        .delete-button:hover {
            background: #7f1d1d;
            color: white;
        }

        .login-notice,
        .empty-state {
            padding: 25px;
            background: #090e17;
            border: 1px dashed #334155;
            border-radius: 12px;
            text-align: center;
            color: #94a3b8;
            margin-bottom: 20px;
        }

        .login-notice a {
            color: #34d399;
            font-weight: 700;
        }

        .success-message {
            padding: 14px;
            background: #064e3b;
            color: #a7f3d0;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error-message {
            padding: 14px;
            background: #450a0a;
            color: #fca5a5;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 2px solid #6ee7b7;
            outline-offset: 4px;
        }

        .footer {
            border-top: 1px solid #243244;
            padding: 30px 20px;
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .article-header {
                padding: 30px 20px;
            }

            .article-body {
                padding: 25px 20px;
                font-size: 15px;
            }

            .comments-section {
                padding: 20px;
            }

            .nav-links {
                gap: 12px;
            }

            .comments-heading h2 {
                font-size: 21px;
            }

            .submit-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="container nav-content">

            <a href="{{ route('home') }}" class="brand">
                TAU<span>Blog.</span>
            </a>

            <div class="nav-links">

                <a href="{{ route('home') }}">Home</a>

                @auth

                    <a href="{{ route('dashboard') }}">
                        Dashboard
                    </a>

                    <a href="{{ route('posts.index') }}">
                        My Posts
                    </a>

                    <a href="{{ route('posts.create') }}"
                       class="nav-button">
                        + New Post
                    </a>

                @else

                    <a href="{{ route('login') }}">
                        Sign In
                    </a>

                    <a href="{{ route('register') }}"
                       class="nav-button">
                        Get Started
                    </a>

                @endauth

            </div>
        </div>
    </nav>

    <main class="container">

        <a href="{{ route('home') }}" class="back-link">
            &larr; Back to all articles
        </a>

        <article class="article-card">

            <header class="article-header">

                <span class="category">
                    {{ $post->category->name }}
                </span>

                <h1>{{ $post->title }}</h1>

                <div class="author-info">

                    <div class="avatar">
                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                    </div>

                    <div>

                        <p class="author-name">
                            {{ $post->user->name }}
                        </p>

                        <p class="date">
                            Published {{ $post->published_at->format('F d, Y') }}
                        </p>

                    </div>

                </div>

            </header>

            <div class="article-body">{{ $post->body }}</div>

        </article>

        <section class="comments-section">

            <div class="comments-heading">

                <h2>Join the discussion</h2>

                <span class="comment-count">
                    {{ $post->comments->count() }}
                </span>

            </div>

            @if(session('success'))

                <div class="success-message" role="status">
                    {{ session('success') }}
                </div>

            @endif

            @foreach($errors->all() as $error)

                <div class="error-message" role="alert">
                    {{ $error }}
                </div>

            @endforeach

            @auth

                <form method="POST"
                      action="{{ route('comments.store', $post) }}"
                      class="comment-form">

                    @csrf

                    <label for="comment-body">
                        Share your thoughts
                    </label>

                    <textarea id="comment-body"
                              name="body"
                              rows="4"
                              placeholder="What do you think about this article?"
                              required>{{ old('body') }}</textarea>

                    <button type="submit" class="submit-button">
                        Post Comment &rarr;
                    </button>

                </form>

            @else

                <div class="login-notice">

                    <a href="{{ route('login') }}">Sign in</a>
                    to join the conversation and share your thoughts.

                </div>

            @endauth

            @forelse($post->comments as $comment)

                <div class="comment">

                    <div class="comment-header">

                        <div class="avatar">
                            {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                        </div>

                        <div>

                            <p class="author-name">
                                {{ $comment->user->name }}
                            </p>

                            <p class="date">
                                {{ $comment->created_at->diffForHumans() }}
                            </p>

                        </div>

                    </div>

                    <p class="comment-text">{{ $comment->body }}</p>

                    @auth

                        @if(auth()->id() === $comment->user_id)

                            <form method="POST"
                                  action="{{ route('comments.destroy', $comment) }}"
                                  onsubmit="return confirm('Delete this comment?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="delete-button">
                                    Delete Comment
                                </button>

                            </form>

                        @endif

                    @endauth

                </div>

            @empty

                <div class="empty-state">
                    No comments yet. Start the conversation!
                </div>

            @endforelse

        </section>

    </main>

    <footer class="footer">

        <p>
            &copy; {{ date('Y') }} TAU Blog Platform.
            All rights reserved.
        </p>

        <p style="margin-top: 8px;">
            TAU-SEN 305 | Advanced Web Application Development
        </p>

    </footer>

</body>
</html>