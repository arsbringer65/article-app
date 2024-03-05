<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $articles = Article::all();
        // $articles = Auth::user()->article ?? 'No  articles yet';
        return view('article.list', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::all();
        return view('article.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = auth()->user()->id;
        // dd($request->all());
        $article = new Article();
        $article->name = $request->input('name');
        $article->description = $request->input('description');
        $article->category_id = $request->input('category_id');
        // $article->image = $request->input('image');

        if ($request->hasFile('image')) {
            $imageName = uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $imagePath = $request->file('image')->storeAs('images', $imageName, 'public');
            $requestData['image'] = url('storage/' . $imagePath); // Full path
        }
        $article->image = $requestData['image'];
        $article->user_id = $user;
        $article->save();

        return redirect()->route('articles')->with('success', 'Article Created Successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $article = Article::findOrFail($id);

        return view('article.show', ['article' => $article]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $article = Article::findOrFail($id);

        return view('article.edit')->with(['article' => $article]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // @dd($request);
        $request->validate([
            'name' => 'required|string|min:3',
            'description' => 'required|string|min:30',
            'image' => 'nullable|mimes:jpg,png,jpeg',
        ]);

        $article = Article::findOrFail($id);

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($article->image) {
                $oldImagePath = public_path(parse_url($article->image, PHP_URL_PATH));
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Handle the new image
            $imageName = uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
            $imagePath = $request->file('image')->storeAs('images', $imageName, 'public');
            $article->image = url('storage/' . $imagePath);
        }

        $article->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);

        return redirect()->route('article.edit', ['id' => $article->id])->with('success', 'Article updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Delete the article and its associated tags
        $article = Article::findOrFail($id);
        $article->delete();

        // Return a success message
        return redirect()->route('articles')->with('success', 'The article has been  deleted!');
        // return response(['message' => 'Deleted Successfully']);
        //
    }
}
