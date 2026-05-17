<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class RecipeController extends Controller
{

    // ======================
    // SHOW RECIPES (ADMIN vs USER)
    // ======================
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->search;

        if (strtolower(trim($user->role)) === 'admin') {
            $query = Recipe::query();
        } else {
            $query = Recipe::where('user_id', $user->id);
        }

        if ($search) {
            $query->where('title', 'LIKE', "%{$search}%");
        }

        $recipes = $query->paginate(6);

        return view('recipes.index', compact('recipes'));
    }

    public function apiPosts()
    {
        try {
            $response = Http::timeout(10)->get('https://jsonplaceholder.typicode.com/posts');

            if ($response->failed()) {
                return view('api.posts', [
                    'posts' => [],
                    'error' => 'API request failed'
                ]);
            }
            $posts = $response->json();

            return view('api.posts', compact('posts'));

        } catch (\Exception $e) {
            return view('api.posts', [
                'posts' => [],
                'error' => 'Unable to load API data'
            ]);
        }
    }

    // ======================
    // SHOW CREATE FORM
    // ======================
    public function create()
    {
        return view('recipes.create');
    }

    // ======================
    // STORE RECIPE
    // ======================
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3',
            'ingredients' => 'required',
            'steps' => 'required',
        ]);

        Recipe::create([
            'title' => $request->title,
            'ingredients' => $request->ingredients,
            'steps' => $request->steps,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('recipes.index')
            ->with('success', 'Recipe added successfully!');
    }

    // ======================
    // EDIT FORM
    // ======================
    public function edit($id)
    {
        $recipe = Recipe::findOrFail($id);
        return view('recipes.edit', compact('recipe'));
    }

    // ======================
    // UPDATE RECIPE
    // ======================
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|min:3',
            'ingredients' => 'required',
            'steps' => 'required',
        ]);

        $recipe = Recipe::findOrFail($id);

        $recipe->update([
            'title' => $request->title,
            'ingredients' => $request->ingredients,
            'steps' => $request->steps,
        ]);

        return redirect()->route('recipes.index');
    }

    // ======================
    // DELETE RECIPE
    // ======================
    public function destroy($id)
    {
        $recipe = Recipe::findOrFail($id);
        $recipe->delete();

        return redirect()->route('recipes.index');
    }
}