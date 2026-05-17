<x-app-layout>
    <h1>🍽️ Add New Recipe</h1>
  
    @if ($errors->any())
        <div class="bg-red-100 text-red-600 p-3 rounded mb-4">

            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif
    <form method="POST" action="/recipes">
        @csrf

        <label>Title</label><br>
        <input type="text" name="title" required><br><br>

        <label>Ingredients</label><br>
        <textarea name="ingredients" required></textarea><br><br>

        <label>Steps</label><br>
        <textarea name="steps" required></textarea><br><br>

        <button type="submit">Save Recipe</button>
    </form>
</x-app-layout>