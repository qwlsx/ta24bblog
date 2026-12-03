<!DOCTYPE html>
<html lang="et">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Postitused</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-base-200 text-base-content">
        <main class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
            <h1 class="mb-8 text-3xl font-bold">Postitused</h1>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <article class="card bg-base-100 shadow-sm">
                        <div class="card-body">
                            <h2 class="card-title">{{ $post->title }}</h2>
                            <p>{{ \Illuminate\Support\Str::limit($post->body, 150) }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </main>
    </body>
</html>
