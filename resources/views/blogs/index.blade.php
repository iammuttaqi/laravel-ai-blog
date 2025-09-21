<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Blogs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <div class="mx-auto max-w-6xl">
            <h1 class="mb-8 text-center text-4xl font-bold text-gray-900">Our Blog</h1>

            @if ($blogs->count() > 0)
                <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($blogs as $blog)
                        <article class="overflow-hidden rounded-lg bg-white shadow-md transition-shadow duration-300 hover:shadow-lg">
                            @if ($blog->image)
                                <div class="aspect-video overflow-hidden">
                                    <img alt="{{ $blog->title }}" class="h-full w-full object-cover transition-transform duration-300 hover:scale-105" src="{{ Storage::temporaryUrl($blog->image, now()->addMinutes(5)) }}">
                                </div>
                            @endif

                            <div class="p-6">
                                <h2 class="mb-3 line-clamp-2 text-xl font-semibold text-gray-900">
                                    <a class="transition-colors hover:text-blue-600" href="{{ route('blogs.show', $blog) }}">
                                        {{ $blog->title }}
                                    </a>
                                </h2>

                                <p class="mb-4 line-clamp-3 text-sm text-gray-600">
                                    {{ Str::limit(strip_tags($blog->content), 150) }}
                                </p>

                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-500">
                                        {{ $blog->created_at->format('M j, Y') }}
                                    </span>

                                    <a class="text-sm font-medium text-blue-600 transition-colors hover:text-blue-800" href="{{ route('blogs.show', $blog) }}">
                                        Read More →
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="py-12 text-center">
                    <div class="mx-auto max-w-md">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-1l-4 4z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No blogs yet</h3>
                        <p class="mt-1 text-sm text-gray-500">Get started by creating your first blog post.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</body>

</html>
