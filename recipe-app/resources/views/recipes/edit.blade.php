<x-app-layout>

<div class="max-w-3xl mx-auto py-8">

    <h1 class="text-2xl font-bold mb-6">✏️ Edit Recipe</h1>

    <!-- ERROR MESSAGES -->
    @if ($errors->any())
        <div class="bg-red-100 text-red-600 p-3 rounded mb-4">

            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    <!-- FORM -->
    <form method="POST" action="{{ route('recipes.update', $recipe->id) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- TITLE -->
        <div>
            <label class="block font-semibold">Recipe Title</label>
            <input type="text" name="title"
                   value="{{ $recipe->title }}"
                   class="w-full border p-2 rounded">
        </div>

        <!-- INGREDIENTS -->
        <div>
            <label class="block font-semibold">Ingredients</label>
            <textarea name="ingredients"
                      class="w-full border p-2 rounded">{{ $recipe->ingredients }}</textarea>
        </div>

        <!-- STEPS -->
        <div>
            <label class="block font-semibold">Steps</label>
            <textarea name="steps"
                      class="w-full border p-2 rounded">{{ $recipe->steps }}</textarea>
        </div>

        <!-- BUTTON -->
        <button type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded">
            Update Recipe
        </button>

    </form>

</div>

</x-app-layout>