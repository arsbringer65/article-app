<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use App\Models\Category;
use App\Services\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index()
    // {
    //     $articles = Article::all();
    //     $categories = Category::all();


    //     // $articles = Auth::user()->article ?? 'No  articles yet';
    //     return view('article.list', ['articles' => $articles, 'categories' => $categories]);
    // }

    public function index(Request $request)
    {
        $articles = Article::query();
        $search = $request->get('search');
        $category_filter = $request->get('category');

        // If there's a search query, filter articles accordingly
        if ($search !== null) {
            $articles->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhereHas('category', function ($query) use ($search) {
                        $query->where('name', 'like', '%' . $search . '%');
                    });
            });
        }
        if ($category_filter !== null) {
            $articles->whereHas('category', function ($query) use ($category_filter) {
                $query->where('name', $category_filter);
            });
        }

        // Retrieve the filtered or all articles
        // $articles = $articles->with('category')->get();
        $articles = $articles->with('category')->paginate(10);

        // Lazy load categories if required
        // $categories = $articles->pluck('category')->unique('id');
        $categories = Category::pluck("name");

        return view('article.list', compact('articles', 'categories'));
    }

    // public function index(Request $request)
    // {
    //     $articles = Article::query();
    //     $categories = Category::all();
    //     $search = $request->get('search');

    //     // If there's a search query, filter articles accordingly
    //     if ($search !== null) {
    //         $articles->where(function ($query) use ($search) {
    //             $query->where('name', 'like', '%' . $search . '%')
    //                 ->orWhere('description', 'like', '%' . $search . '%')
    //                 ->orWhereHas('category', function ($query) use ($search) {
    //                     $query->where('name', 'like', '%' . $search . '%');
    //                 });
    //         });
    //     }

    //     // Retrieve the filtered or all articles
    //     $articles = $articles->get();

    //     return view('article.list', compact('articles', 'categories'));
    // }
    public function my_index()
    {
        // $articles = Article::all();
        $articles = Auth::user()->article;

        $categories = Category::all();
        // $articles = Auth::user()->article ?? 'No  articles yet';
        return view('article.my_list', ['articles' => $articles, 'categories' => $categories]);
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
    public function store(ArticleRequest $request)
    {
        // $request->validate([
        //     'name' => 'required|string',
        //     'description' => 'required|string',
        //     'image' => 'required|mimes:jpg,png,jpeg',
        //     'category_id' => 'required|string'
        // ]);
        $user = auth()->user()->id;
        // dd($request->all());
        $article = new Article();
        $article->name = $request->input('name');
        $article->description = $request->input('description');
        $article->category_id = $request->input('category_id');
        $article->user_id = $user;
        $article->save();
        // $article->image = $request->input('image');

        // if ($request->hasFile('image')) {
        //     $imageName = uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
        //     $imagePath = $request->file('image')->storeAs('images', $imageName, 'public');
        //     $requestData['image'] = url('storage/' . $imagePath); // Full path
        //     $article->path = $imagePath;
        //     $article->directory = $requestData['image'];
        //     $article->filename = $imageName;
        //     $article->save();
        // }

        if ($request->hasFile('image')) {
            $image = Helper::upload_image($request->file('image', $article->id), "upload/article");
            $article->path = $image['path'];
            $article->directory = $image['directory'];
            $article->filename = $image['filename'];
            $article->save();
        }

        return redirect()->route('articles')->with('success', 'Article Created Successfully!');



        // return redirect()->back()->with('success', 'Article Created Successfully!');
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

    public function show_by_category($id)
    {
        $categories = Category::all();
        $articles = Category::with('article')->findOrFail($id);
        // $categories = Category::with('article')->findOrFail($id)->get();

        // return view('article.categorized', ['categories' => $categories]);
        return view('article.categorized', ['categories' => $categories, 'articles' => $articles]);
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
        $categories = Category::all();

        return view('article.edit')->with(['article' => $article, 'categories' => $categories]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function update(ArticleRequest $request, $id)
    {
        // @dd($request);
        // $request->validate([
        //     'name' => 'required|string',
        //     'description' => 'required|string',
        //     'image' => 'nullable|mimes:jpg,png,jpeg',
        //     'category_id' => 'nullable|string'
        // ]);

        $article = Article::findOrFail($id);
        // if ($request->hasFile('image')) {
        //     // Delete old image if it exists
        //     if ($article->image) {
        //         $oldImagePath = public_path(parse_url($article->image, PHP_URL_PATH));
        //         if (file_exists($oldImagePath)) {
        //             unlink($oldImagePath);
        //         }
        //     }

        //     // Handle the new image
        //     $imageName = uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
        //     $imagePath = $request->file('image')->storeAs('images', $imageName, 'public');
        //     $article->path = url('storage/' . $imagePath);
        //     $article->directory = $imagePath;
        //     $article->filename = $imageName;
        // }

        if ($request->hasFile('image')) {
            $image = Helper::upload_image($request->file('image', $article->id), "upload/article");
            $article->path = $image['path'];
            $article->directory = $image['directory'];
            $article->filename = $image['filename'];
            $article->save();
        }



        $article->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'category_id' => $request->input('category_id'),
        ]);

        // @dd($request);

        return redirect()->route('article.edit', ['id' => $article->id])->with('success', 'Article updated successfully');
        // return redirect()->route('articles')->with('success', 'Article updated successfully');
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

    // public function search(Request $request)
    // {
    //     $search = $request->get('search');
    //     $articles = Article::where('title', 'like', '%' . $search . '%')->get();

    //     return view('articles.index', ['articles' => $articles]);
    // }
}
