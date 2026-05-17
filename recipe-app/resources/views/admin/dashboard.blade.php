<x-app-layout>

<div class="max-w-6xl mx-auto py-10">

    <h1 class="text-3xl font-bold text-dark gray-800">
        👑 Admin Dashboard
    </h1>

    <p class="text-gray-600 mt-1">
        Welcome {{ Auth::user()->name }} (Admin)
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">

        <div class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="font-bold">📋 Manage Recipes</h2>
            <a href="{{ route('recipes.index') }}" class="text-blue-500">Open</a>
        </div>

        <div class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="font-bold">🌐 API Data</h2>
            <a href="{{ route('api.posts') }}" class="text-blue-500">Open</a>
        </div>

        <div class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="font-bold">⚙ System</h2>
            <p class="text-dark gray-500">Admin controls</p>
        </div>

    </div>

</div>

</x-app-layout>