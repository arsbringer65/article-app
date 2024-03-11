@extends('_layout.app')

@section('title', 'Create Article')

@section('content')
    <div class="row m-3">
        <div class="card p-3 mx-auto " style="width: 18em; min-width:50%;>
            <h1>@yield('title')</h1>
            <form action="{{ route('article.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <x-messages />
                <div class="mb-3">
                    <select class="form-select" aria-label="Default select example" name="category_id" required>
                        <option disabled selected value="uncategorized">Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" name="name">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="formFile" class="form-label">Default file input example</label>
                    <input class="form-control" type="file" name="image">
                </div>
                <div class="d-grid gap-2 mb-3">
                    <input class="btn btn-primary ct-btn-primary ct-bg-color-dark" type="submit" value="Submit">
                </div>
            </form>
            <button class="btn btn-primary ct-btn-secondary ct-bg-color-dark" type="button"
                onclick="location.href='{{ route('articles') }}'">Back</button>
        </div>
    </div>

@endsection
