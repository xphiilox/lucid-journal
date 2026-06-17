<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog Admin</title>
    <style>
        body {
            margin: 0;
            background: #101414;
            color: #f6fff9;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        main {
            width: min(960px, calc(100% - 32px));
            margin: 40px auto;
        }

        h1 {
            margin: 0 0 24px;
            font-size: 28px;
            font-weight: 700;
        }

        form,
        article {
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.06);
            padding: 20px;
        }

        form {
            display: grid;
            gap: 16px;
        }

        label {
            display: grid;
            gap: 8px;
            color: rgba(246, 255, 249, 0.8);
            font-size: 14px;
        }

        input,
        textarea {
            display: block;
            width: 100%;
            max-width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 8px;
            background: rgba(0, 0, 0, 0.28);
            color: inherit;
            font: inherit;
            padding: 12px;
        }

        textarea {
            min-height: 320px;
            line-height: 1.8;
            resize: vertical;
        }

        button {
            justify-self: start;
            border: 0;
            border-radius: 8px;
            background: #dfffe9;
            color: #111;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
            padding: 11px 18px;
        }

        .status {
            margin-bottom: 16px;
            color: #b7ffca;
        }

        .posts {
            display: grid;
            gap: 14px;
            margin-top: 28px;
        }

        article h2 {
            margin: 0 0 8px;
            font-size: 18px;
        }

        article time {
            color: rgba(246, 255, 249, 0.58);
            font-size: 13px;
        }

        article p {
            color: rgba(246, 255, 249, 0.78);
            line-height: 1.8;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
    <main>
        <h1>Blog Admin</h1>

        @if (session('status'))
            <p class="status">{{ session('status') }}</p>
        @endif

        <form method="post" action="/admin/blog">
            @csrf
            <label>
                Title
                <input name="title" value="{{ old('title') }}" maxlength="120" required>
            </label>

            <label>
                Body
                <textarea name="body" required placeholder="sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_sample_text_">{{ old('body') }}</textarea>
            </label>

            <button type="submit">Publish</button>
        </form>

        <section class="posts" aria-label="Published posts">
            @foreach ($posts as $post)
                <article>
                    <h2>{{ $post->title }}</h2>
                    @if ($post->published_at)
                        <time datetime="{{ $post->published_at->toISOString() }}">{{ $post->published_at->format('Y年m月d日 H:i') }}</time>
                    @endif
                    <p>{{ \Illuminate\Support\Str::limit($post->body, 280) }}</p>
                </article>
            @endforeach
        </section>
    </main>
</body>
</html>
