<x-app-layout>

<div class="max-w-6xl mx-auto py-8">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold">🍽️ Recipes</h1>

        <a href="{{ route('recipes.create') }}"
           class="bg-blue-500 text-white px-4 py-2 rounded">
            ➕ Add Recipe
        </a>

    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- SEARCH -->
    <form method="GET" action="{{ route('recipes.index') }}" class="mb-6">

        <input type="text" name="search"
               placeholder="Search recipe..."
               class="border p-2 rounded w-1/2">

        <button class="bg-gray-700 text-white px-3 py-2 rounded">
            Search
        </button>

    </form>

    <!-- CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        @forelse($recipes as $recipe)

            <div class="bg-white shadow-lg rounded-xl p-5 border">

                <!-- TITLE -->
                <h2 class="text-xl font-bold mb-2">
                    {{ $recipe->title }}
                </h2>

                <!-- DETAILS -->
                <p><strong>Ingredients:</strong> {{ $recipe->ingredients }}</p>
                <p><strong>Steps:</strong> {{ $recipe->steps }}</p>

                <p class="text-sm text-gray-500 mt-2">
                    👤 {{ $recipe->user->name ?? 'Admin' }}
                </p>

                <!-- ACTIONS -->
                <div class="mt-4 flex gap-2">

                    <!-- EDIT -->
                    <a href="{{ route('recipes.edit', $recipe->id) }}"
                       class="bg-yellow-400 text-white px-3 py-1 rounded">
                        Edit
                    </a>

                    <!-- DELETE -->
                    <form method="POST" action="{{ route('recipes.destroy', $recipe->id) }}">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                onclick="return confirm('Delete this recipe?')"
                                class="bg-red-500 text-white px-3 py-1 rounded">
                            Delete
                        </button>

                    </form>

                </div>

            </div>

        @empty

            <p class="text-gray-500">No recipes found.</p>

        @endforelse

    </div>

    <!-- PAGINATION -->
    <div class="mt-6">
        {{ $recipes->links() }}
    </div>

</div>

</x-app-layout>