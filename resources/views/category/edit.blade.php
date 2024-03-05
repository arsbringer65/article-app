@extends('_layout.app')

@section('title', 'Edit Category:')

@section('content')
    {{-- @dd($category) --}}
    <div>
        <div class="d-flex justify-content-between">
            <h1>@yield('title') {{ $category->category_name }}</h1>
            <input class="btn btn-primary ct-btn-primary rounded-pill w-25" type="button" value="Back"
                onclick="location.href='{{ route('category.show', ['id' => $category]) }}'" />
        </div>

        <div class="card p-3 w-75 mx-auto mt-3">
            <x-messages />

            <form action="{{ route('category.update', ['id' => $category]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <br>
                <div class="mb-3">
                    <input class="form-control" type="text" name="category_name" id="name"
                        value="{{ $category->category_name }}">
                </div>

                <input class="btn btn-primary ct-bg-color-dark rounded-pill" type="submit" value="Update">
            </form>

        </div>


    </div>
@endsection
