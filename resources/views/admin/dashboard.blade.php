@extends('layouts.admin')

@section('header', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Stats Card: News -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-500 mr-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium">Total News</p>
                <p class="text-2xl font-bold text-gray-800">{{ \App\Models\News::count() }}</p>
            </div>
        </div>

        <!-- Stats Card: Categories -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium">Categories</p>
                <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Category::count() }}</p>
            </div>
        </div>

        <!-- Stats Card: Comments -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-500 mr-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium">Comments</p>
                <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Comment::count() }}</p>
            </div>
        </div>
    </div>

    <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Latest News</h3>
            <ul>
                @foreach(\App\Models\News::latest()->take(5)->get() as $news)
                    <li class="border-b last:border-0 py-3 flex justify-between items-center">
                        <span class="text-gray-700">{{ $news->title }}</span>
                        <span class="text-xs text-gray-500">{{ $news->created_at->diffForHumans() }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
