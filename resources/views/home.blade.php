@extends('layouts.frontend')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold mb-4 border-b pb-2 border-gray-200">Latest News</h2>
        
        @if($latestNews->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($latestNews as $item)
                    <div class="bg-white shadow-md rounded-lg overflow-hidden hover:shadow-xl transition flex flex-col h-full">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400">No Image</span>
                            </div>
                        @endif
                        
                        <div class="p-4 flex-1 flex flex-col">
                            <div class="mb-2">
                                <span class="text-xs font-semibold px-2 py-1 bg-blue-100 text-blue-600 rounded">{{ $item->category->name }}</span>
                                <span class="text-xs text-gray-500 float-right">{{ $item->created_at->format('M d, Y') }}</span>
                            </div>
                            
                            <h3 class="text-lg font-bold hover:text-blue-600 transition mb-2">
                                <a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a>
                            </h3>
                            
                            <p class="text-gray-600 text-sm mb-4 flex-1">{{ Str::limit(strip_tags($item->content), 100) }}</p>
                            
                            <a href="{{ route('news.show', $item->slug) }}" class="inline-block text-center w-full py-2 border border-blue-500 text-blue-500 rounded hover:bg-blue-500 hover:text-white transition">
                                Read More
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $latestNews->links() }}
            </div>
        @else
            <div class="text-center py-12 bg-white rounded-lg shadow">
                <p class="text-gray-500 text-lg">No news available yet.</p>
            </div>
        @endif
    </div>
@endsection
