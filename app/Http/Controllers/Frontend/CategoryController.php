<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('viewAny', Category::class);
        $categories = Category::withCount('article')
            ->get();
        return view('category.list', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('category.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(CategoryRequest $request)
    {
        $user = auth()->user()->id;
        // dd($request->all());
        $category = new category();
        $category->name = $request->input('name');
        // $category->user_id = $user;
        $category->save();

        return redirect()->route('categories')->with('success', 'Category Created Successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\category  $category
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $category = Category::with('article')->findOrFail($id);


        return view('category.show', ['category' => $category]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $category = category::findOrFail($id);

        return view('category.edit')->with(['category' => $category]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Models\category  $category
     * @return \Illuminate\Http\Response
     */


    public function update(Request $request, $id)
    {
        // dd($request); // Check the request data

        $request->validate([
            'name' => 'required|string|min:3',
        ]);

        $category = Category::findOrFail($id);

        $category->update([
            'name' => $request->input('name'),
        ]);

        return redirect()->route('category.edit', ['id' => $category->id])->with('success', 'Category updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Delete the category and its associated tags
        $category = Category::findOrFail($id);
        $category->delete();

        // Return a success message
        return redirect()->route('categories')->with('success', 'The Category has been  deleted!');
        // return response(['message' => 'Deleted Successfully']);
        //
    }
}
