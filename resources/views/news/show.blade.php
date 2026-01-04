@extends('layouts.frontend')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Content -->
    <div class="lg:col-span-2">
        <article class="bg-white shadow-lg rounded-lg overflow-hidden p-6 mb-8">
            <span class="text-blue-600 font-semibold">{{ $news->category->name }}</span>
            <h1 class="mt-2 text-3xl font-bold">{{ $news->title }}</h1>
            <p class="text-gray-500 text-sm mt-2">{{ $news->created_at->format('d M Y') }}</p>

            @if($news->image)
                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-auto mt-6 rounded">
            @endif

            <div class="mt-6 prose max-w-none">
                {!! $news->content !!}
            </div>
        </article>

        <!-- Comments Section -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden p-6">
            <h3 class="text-xl font-bold mb-4">Comments ({{ $news->comments->count() }})</h3>
            
            <form action="{{ route('news.comment', $news->id) }}" method="POST" class="mb-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <input type="text" name="name" placeholder="Name" class="border rounded p-2 w-full" required>
                    <input type="email" name="email" placeholder="Email (Optional)" class="border rounded p-2 w-full">
                </div>
                <textarea name="comment_text" rows="3" placeholder="Write a comment..." class="border rounded p-2 w-full mb-4" required></textarea>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Post Comment</button>
            </form>

            <div class="space-y-4">
                @foreach($news->comments as $comment)
                    <div class="border-b pb-4">
                        <div class="flex justify-between items-center mb-1">
                            <span class="font-bold">{{ $comment->name }}</span>
                            <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-700">{{ $comment->comment_text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Sidebar / Related News -->
    <div class="lg:col-span-1">
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-xl font-bold mb-4">Related News</h3>
            <div class="space-y-4">
                @foreach($relatedNews as $related)
                    <div class="flex items-start">
                        @if($related->image)
                            <img src="{{ asset('storage/' . $related->image) }}" alt="thumb" class="w-16 h-16 object-cover rounded mr-3">
                        @endif
                        <div>
                            <h4 class="font-bold text-sm hover:text-blue-600">
                                <a href="{{ route('news.show', $related->slug) }}">{{ $related->title }}</a>
                            </h4>
                            <span class="text-xs text-gray-500">{{ $related->created_at->format('d M') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
