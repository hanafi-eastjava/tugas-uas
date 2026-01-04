@extends('layouts.frontend')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold border-b-2 border-blue-600 inline-block pb-2">{{ $category->name }}</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($news as $item)
        <div class="bg-white shadow-md rounded-lg overflow-hidden hover:shadow-xl transition">
            @if($item->image)
                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full h-48 object-cover">
            @endif
            <div class="p-4">
                <h3 class="mt-2 text-xl font-bold hover:text-blue-600 transition">
                    <a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a>
                </h3>
                <p class="mt-2 text-gray-600 text-sm">{{ Str::limit(strip_tags($item->content), 100) }}</p>
                <div class="mt-3 flex justify-between items-center">
                    <span class="text-xs text-gray-500">{{ $item->created_at->format('d M Y') }}</span>
                    <a href="{{ route('news.show', $item->slug) }}" class="text-blue-600 text-sm hover:underline">Read More</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-8">
    {{ $news->links() }}
</div>
@endsection
