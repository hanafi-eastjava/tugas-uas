@extends('layouts.admin')

@section('header', 'Manage News')

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 text-gray-900">
        <div class="mb-4 flex justify-between items-center">
            <h3 class="text-lg font-bold">News List</h3>
            <a href="{{ route('admin.news.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Add New
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead>
                    <tr>
                        <th class="py-2 px-4 border-b text-left">Title</th>
                        <th class="py-2 px-4 border-b text-left">Category</th>
                        <th class="py-2 px-4 border-b text-left">Status</th>
                        <th class="py-2 px-4 border-b text-center">Image</th>
                        <th class="py-2 px-4 border-b text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($news as $item)
                    <tr>
                        <td class="py-2 px-4 border-b">{{ Str::limit($item->title, 50) }}</td>
                        <td class="py-2 px-4 border-b">{{ $item->category->name }}</td>
                        <td class="py-2 px-4 border-b">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $item->status === 'publish' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="py-2 px-4 border-b text-center">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="Img" class="h-10 w-10 object-cover inline-block rounded">
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-2 px-4 border-b text-center">
                            <a href="{{ route('admin.news.edit', $item) }}" class="text-blue-500 hover:underline mr-2">Edit</a>
                            <form action="{{ route('admin.news.destroy', $item) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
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
                {{ $news->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
