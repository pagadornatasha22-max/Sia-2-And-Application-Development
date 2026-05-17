<x-app-layout>

<div class="max-w-6xl mx-auto py-10">

    <!-- HEADER -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            👤 User Dashboard
        </h1>

        <p class="text-gray-600 mt-1">
            Welcome {{ Auth::user()->name }} | Role: {{ Auth::user()->role }}
        </p>
    </div>

    <!-- CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- ADD RECIPE -->
        <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition">
            <h2 class="text-xl font-semibold mb-2">➕ Add Recipe</h2>
            <p class="text-gray-500 mb-4">Create your own recipe</p>

            <a href="{{ route('recipes.create') }}"
               class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Open
            </a>
        </div>

        <!-- MY RECIPES -->
        <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition">
            <h2 class="text-xl font-semibold mb-2">📋 My Recipes</h2>
            <p class="text-gray-500 mb-4">View your saved recipes</p>

            <a href="{{ route('recipes.index') }}"
               class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                View
            </a>
        </div>

        <!-- API -->
        <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition">
            <h2 class="text-xl font-semibold mb-2">🌐 API Data</h2>
            <p class="text-gray-500 mb-4">External data from API</p>

            <a href="{{ route('api.posts') }}"
               class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">
                Open
            </a>
        </div>

    </div>

</div>

</x-app-layout>