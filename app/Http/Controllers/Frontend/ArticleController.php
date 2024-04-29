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
                $query->where('id', $category_filter);
            });
        }

        // Retrieve the filtered or all articles
        // $articles = $articles->with('category')->get();
        $articles = $articles->with('category')->latest()->paginate(10);

        // Lazy load categories if required
        // $categories = $articles->pluck('category')->unique('id');
        $categories = Category::all();

        return view('article.list', compact('articles', 'categories', 'category_filter'));
    }



    public function load_more(Request $request)
    {
        $page = $request->get('page');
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
                $query->where('id', $category_filter);
            });
        }
        // Fetch articles for the specified page
        // $articles = Article::paginate(6, ['*'], 'page', $page);
        $articles = $articles->with('category')->latest()->paginate(6);
        return view('article.load_more', compact('articles'))->render();
    }

    public function my_index(Request $request)
    {
        // // $articles = Article::all();
        // $user = Auth::user();
        // // $articles = Article::query();
        // $articles = $user->article()->with('category')->latest()->paginate(6);

        // $categories = Category::pluck('name');
        // // $articles = Auth::user()->article ?? 'No  articles yet';
        // return view('article.my_list', ['articles' => $articles, 'categories' => $categories]);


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
        $articles = $articles->where('user_id', Auth::user()->id)->with('category')->latest()->paginate(6);

        // Lazy load categories if required
        // $categories = $articles->pluck('category')->unique('id');
        $categories = Category::pluck("name");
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
        // dd($request->all());

        $user = auth()->user()->id;
        $article = new Article();
        $article->name = $request->input('name');
        $article->description = $request->input('description');
        $article->category_id = $request->input('category_id');
        $article->user_id = $user;
        $article->save();


        if ($request->hasFile('image')) {
            $image = Helper::upload_image($request->file('image'), "upload/article");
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


        $article = Article::findOrFail($id);


        if ($request->hasFile('image')) {
            $image = Helper::upload_image($request->file('image'), "upload/article");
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
}
