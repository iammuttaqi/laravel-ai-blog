<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ $blog->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <div class="mx-auto max-w-4xl">
            <!-- Back button -->
            <div class="mb-6">
                <a class="inline-flex items-center text-blue-600 transition-colors hover:text-blue-800" href="{{ route('blogs.index') }}">
                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M15 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                    Back to all blogs
                </a>
            </div>

            <article class="overflow-hidden rounded-lg bg-white shadow-md">
                @if ($blog->image)
                    <div class="aspect-video overflow-hidden">
                        <img alt="{{ $blog->title }}" class="h-full w-full object-cover" src="{{ Storage::temporaryUrl($blog->image, now()->addMinutes(5)) }}">
                    </div>
                @endif

                <div class="p-8">
                    <header class="mb-8">
                        <h1 class="mb-4 text-4xl font-bold text-gray-900">{{ $blog->title }}</h1>

                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                            Published on {{ $blog->created_at->format('F j, Y') }}

                            @if ($blog->updated_at != $blog->created_at)
                                <span class="mx-2">•</span>
                                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                </svg>
                                Updated {{ $blog->updated_at->format('F j, Y') }}
                            @endif
                        </div>
                    </header>

                    <div class="prose prose-lg max-w-none leading-relaxed text-gray-700">
                        {!! $blog->content !!}
                    </div>
                </div>
            </article>

            <!-- Navigation to other posts -->
            <div class="mt-8 border-t border-gray-200 pt-8">
                <div class="flex justify-center">
                    <a class="rounded-lg bg-blue-600 px-6 py-3 font-medium text-white transition-colors hover:bg-blue-700" href="{{ route('blogs.index') }}">
                        View All Blog Posts
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
