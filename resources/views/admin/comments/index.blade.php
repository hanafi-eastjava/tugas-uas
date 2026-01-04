@extends('layouts.admin')

@section('header', 'Manage Comments')

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 text-gray-900">
        <div class="mb-4">
            <h3 class="text-lg font-bold">Comments List</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr>
                        <th class="py-2 px-4 border-b text-left">News</th>
                        <th class="py-2 px-4 border-b text-left">User</th>
                        <th class="py-2 px-4 border-b text-left">Comment</th>
                        <th class="py-2 px-4 border-b text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($comments as $comment)
                    <tr>
                        <td class="py-2 px-4 border-b">
                            @if($comment->news)
                                <a href="{{ route('admin.news.edit', $comment->news) }}" class="text-blue-500 hover:underline">
                                    {{ Str::limit($comment->news->title, 30) }}
                                </a>
                            @else
                                <span class="text-red-500">Deleted News</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 border-b">
                            <span class="font-semibold">{{ $comment->name }}</span><br>
                            <span class="text-xs text-gray-500">{{ $comment->email }}</span>
                        </td>
                        <td class="py-2 px-4 border-b">{{ Str::limit($comment->comment_text, 50) }}</td>
                        <td class="py-2 px-4 border-b text-center">
                            <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">
                {{ $comments->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
