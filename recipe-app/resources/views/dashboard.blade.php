<x-app-layout>
    <div class="max-w-6xl mx-auto py-6 px-4">

        <!-- HEADER -->
        <div class="bg-white p-6 rounded-lg shadow mb-6">
            <h2 class="text-xl font-bold mb-2">
                👋 Welcome, {{ Auth::user()->name }}
            </h2>

            <span class="px-3 py-1 text-sm text-white rounded
                {{ Auth::user()->role === 'admin' ? 'bg-green-500' : 'bg-blue-500' }}">
                {{ Auth::user()->role }}
            </span>

            <!-- NAVIGATION -->
            <div class="mt-4 space-x-3">

                <button type="button"
                    onclick="window.location.href='/recipes/create'"
                    class="bg-green-500 text-white px-4 py-2 rounded">
                    ➕ Add Recipe
                </button>

                <button type="button"
                    onclick="window.location.href='/recipes'"
                    class="bg-blue-500 text-white px-4 py-2 rounded">
                    📋 My Recipes
                </button>

                <button type="button"
                    onclick="window.location.href='/api-posts'"
                    class="bg-purple-500 text-white px-4 py-2 rounded">
                    🌐 API Data
                </button>

            </div>
        </div>

        <!-- RECIPES -->
        <div class="bg-white p-6 rounded-lg shadow mb-6">
            <h3 class="text-lg font-bold mb-4">🍽️ Recipes</h3>

            @forelse($recipes as $recipe)
                <div class="border-b py-2">
                    <h4 class="font-semibold">{{ $recipe->title }}</h4>
                    <p><strong>Ingredients:</strong> {{ $recipe->ingredients }}</p>
                    <p><strong>Steps:</strong> {{ $recipe->steps }}</p>
                </div>
            @empty
                <p>No recipes found.</p>
            @endforelse
        </div>

        <!-- PUBLIC API -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-bold mb-4">🌐 Public API Posts</h3>

            @forelse($posts as $post)
                <div class="mb-3 border-b pb-2">
                    <h4 class="font-semibold">{{ $post['title'] }}</h4>
                    <p>{{ $post['body'] }}</p>
                </div>
            @empty
                <p>Unable to load API data.</p>
            @endforelse
        </div>

    </div>
</x-app-layout>