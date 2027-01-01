<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAU Blog | Discover and Share</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            color: #0f172a;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 92%;
            max-width: 1180px;
            margin: auto;
        }

        .navbar {
            background: #0f172a;
            color: white;
            padding: 20px 0;
        }

        .nav-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .brand {
            font-size: 26px;
            font-weight: 800;
            color: white;
            text-decoration: none;
        }

        .brand span {
            color: #60a5fa;
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .nav-links a {
            color: #e2e8f0;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: #60a5fa;
        }

        .nav-button {
            background: #2563eb;
            padding: 11px 20px;
            border-radius: 8px;
        }

        .hero {
            background: linear-gradient(120deg, #0f172a, #1e40af, #2563eb);
            color: white;
            padding: 75px 20px 95px;
            text-align: center;
        }

        .hero-label {
            display: inline-block;
            padding: 8px 16px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 30px;
            font-size: 13px;
            letter-spacing: 2px;
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 52px);
            font-weight: 800;
            line-height: 1.2;
            margin: 22px 0 16px;
        }

        .hero p {
            color: #dbeafe;
            font-size: 17px;
            max-width: 650px;
            margin: auto;
            line-height: 1.7;
        }

        .search-panel {
            position: relative;
            margin-top: -35px;
            background: white;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(15,23,42,0.09);
        }

        .search-form {
            display: grid;
            grid-template-columns: 2fr 1fr auto auto;
            gap: 12px;
            align-items: center;
        }

        .search-form input,
        .search-form select {
            width: 100%;
            min-width: 0;
            height: 48px;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #f8fafc;
            color: #0f172a;
            font-size: 14px;
        }

        .search-button {
            height: 48px;
            background: #2563eb;
            color: white;
            padding: 0 25px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
        }

        .search-button:hover {
            background: #1d4ed8;
        }

        .reset-button {
            color: #64748b;
            padding: 12px;
            text-align: center;
            text-decoration: none;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin: 42px 0 24px;
        }

        .section-heading h2 {
            font-size: 28px;
            font-weight: 800;
            margin: 0;
        }

        .section-heading p {
            color: #64748b;
            margin-top: 7px;
            font-size: 14px;
        }

        .post-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        .post-card {
            display: flex;
            flex-direction: column;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .post-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(15,23,42,0.1);
        }

        .card-banner {
            height: 100px;
            background: linear-gradient(135deg, #1e3a8a, #60a5fa);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
            font-weight: bold;
        }

        .card-content {
            padding: 24px;
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-wrap: anywhere;
        }

        .category {
            align-self: flex-start;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .post-card h3 {
            font-size: 22px;
            font-weight: 750;
            line-height: 1.4;
            margin: 16px 0 10px;
        }

        .post-description {
            color: #475569;
            line-height: 1.7;
            font-size: 14px;
            margin-bottom: 22px;
        }

        .post-meta {
            color: #64748b;
            font-size: 12px;
            border-top: 1px solid #e2e8f0;
            padding-top: 16px;
            margin-top: auto;
        }

        .read-more {
            display: inline-block;
            margin-top: 18px;
            color: #2563eb;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
        }

        .empty-state {
            grid-column: 1 / -1;
            background: white;
            border: 1px dashed #cbd5e1;
            border-radius: 16px;
            padding: 60px 20px;
            text-align: center;
        }

        .empty-icon {
            background: #dbeafe;
            color: #2563eb;
            width: 65px;
            height: 65px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .empty-state h3 {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #64748b;
            margin-bottom: 25px;
        }

        .primary-link {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }

        .pagination {
            margin: 35px 0;
        }

        .footer {
            margin-top: 60px;
            background: #0f172a;
            color: #94a3b8;
            text-align: center;
            padding: 30px 20px;
            font-size: 14px;
        }

        @media (max-width: 900px) {
            .post-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .search-form {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 600px) {
            .post-grid,
            .search-form {
                grid-template-columns: 1fr;
            }

            .hero {
                padding: 55px 20px 75px;
            }

            .nav-links {
                gap: 12px;
            }

            .search-panel {
                padding: 16px;
            }
        }
    
        /* Midnight emerald theme */
        body { background: #090e17; color: #f1f5f9; color-scheme: dark; }
        .navbar { background: #090e17; border-bottom: 1px solid #243244; }
        .brand span, .read-more { color: #34d399; }
        .nav-links a { color: #cbd5e1; }
        .nav-links a:hover { color: #6ee7b7; }
        .nav-button, .search-button, .primary-link { background: #10b981; color: #052e24 !important; font-weight: 800; }
        .nav-button:hover, .search-button:hover, .primary-link:hover { background: #6ee7b7; }
        .hero { background: radial-gradient(ellipse at top, #064e3b, transparent 70%), #090e17; }
        .hero-label { color: #6ee7b7; background: #102c28; border-color: #065f46; }
        .hero h1 { color: #f1f5f9; font-weight: 900; letter-spacing: -1.5px; }
        .hero h1 span { color: #34d399; }
        .hero p, .section-heading p, .post-description, .post-meta, .empty-state p, .reset-button { color: #a3b2c5; }
        .search-panel, .post-card, .empty-state { background: #111c2d; border: 1px solid #243244; }
        .search-panel { box-shadow: 0 15px 40px #0005; }
        .search-form input, .search-form select { background: #090e17; color: #f1f5f9; border-color: #334155; }
        .search-form input::placeholder { color: #94a3b8; }
        .post-card:hover { border-color: #10b981; box-shadow: 0 10px 30px #10b98120; }
        .card-banner { height: 145px; background: linear-gradient(135deg, #022c22, #059669); color: #d1fae5; font-size: 48px; }
        .post-card:nth-child(3n + 2) .card-banner { background: linear-gradient(135deg, #083344, #0e7490); }
        .post-card:nth-child(3n + 3) .card-banner { background: linear-gradient(135deg, #1e1b4b, #6d28d9); }
        .category, .empty-icon { background: #064e3b; color: #a7f3d0; }
        .post-meta { border-color: #243244; }
        .empty-state { border-style: dashed; }
        .footer { background: #090e17; border-top: 1px solid #243244; }
        .pagination a, .pagination span { background-color: #111c2d; color: #d1fae5; border-color: #334155; }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible { outline: 2px solid #6ee7b7; outline-offset: 3px; }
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
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('posts.index') }}">My Posts</a>
                    <a href="{{ route('posts.create') }}" class="nav-button">
                        + New Post
                    </a>
                @else
                    <a href="{{ route('login') }}">Sign In</a>
                    <a href="{{ route('register') }}" class="nav-button">
                        Get Started
                    </a>
                @endauth

            </div>
        </div>
    </nav>

    <header class="hero">

        <span class="hero-label">THE STUDENT BLOGGING COMMUNITY</span>

        <h1>Ideas worth sharing.<br><span>Stories worth reading.</span></h1>

        <p>
            Explore new ideas, discover interesting articles and share
            your knowledge with a growing community of writers.
        </p>

    </header>

    <main class="container">

        <div class="search-panel">

            <form method="GET"
                  action="{{ route('home') }}"
                  class="search-form">

                <input type="search"
                       name="search"
                       aria-label="Search articles"
                       value="{{ request('search') }}"
                       placeholder="Search articles by title or content...">

                <select name="category" aria-label="Filter by category">

                    <option value="">All Categories</option>

                    @foreach($categories as $category)

                        <option value="{{ $category->slug }}"
                            @selected(request('category') === $category->slug)>
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>

                <button type="submit" class="search-button">
                    Search
                </button>

                <a href="{{ route('home') }}" class="reset-button">
                    Reset
                </a>

            </form>

        </div>

        <div class="section-heading">

            <div>
                <h2>Latest Articles</h2>
                <p>Explore published stories from our community.</p>
            </div>

            <p>{{ $posts->total() }} article(s) found</p>

        </div>

        <div class="post-grid">

            @forelse($posts as $post)

                <article class="post-card">

                    <div class="card-banner">
                        {{ strtoupper(substr($post->category->name, 0, 1)) }}
                    </div>

                    <div class="card-content">

                        <span class="category">
                            {{ $post->category->name }}
                        </span>

                        <h3>{{ $post->title }}</h3>

                        <p class="post-description">
                            {{ \Illuminate\Support\Str::limit($post->body, 140) }}
                        </p>

                        <div class="post-meta">
                            By {{ $post->user->name }}
                            <br>
                            {{ $post->published_at->format('F d, Y') }}
                        </div>

                        <a href="{{ route('blog.show', $post) }}"
                           class="read-more">
                            Read Article &rarr;
                        </a>

                    </div>

                </article>

            @empty

                <div class="empty-state">

                    <div class="empty-icon">&#9998;</div>

                    <h3>No articles found</h3>

                    <p>
                        Try another search or explore a different category.
                    </p>

                    @auth
                        <a href="{{ route('posts.create') }}"
                           class="primary-link">
                            Write an Article
                        </a>
                    @else
                        <a href="{{ route('home') }}"
                           class="primary-link">
                            Browse Articles
                        </a>
                    @endauth

                </div>

            @endforelse

        </div>

        <div class="pagination">
            {{ $posts->links() }}
        </div>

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
