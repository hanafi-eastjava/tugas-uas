<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}

                    @if(auth()->user()->is_admin)
                        <div class="mt-4 border-t pt-4">
                            <h3 class="font-bold text-lg mb-2">Admin Panel</h3>
                            <div class="flex space-x-4">
                                <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Manage Categories</a>
                                <a href="{{ route('admin.news.index') }}" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Manage News</a>
                                <a href="{{ route('admin.comments.index') }}" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Manage Comments</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
