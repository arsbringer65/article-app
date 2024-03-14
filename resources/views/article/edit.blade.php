@extends('_layout.app')

@section('title', 'Edit Article:')

@section('content')
    {{-- @dd($article) --}}
    <div>
        <div class="d-flex justify-content-between">
            <h1>@yield('title') {{ $article->name }}</h1>
            <input class="btn btn-primary ct-btn-secondary rounded-pill w-25" type="button" value="Back"
                onclick="location.href='{{ route('article.show', ['id' => $article]) }}'" />
        </div>

        <x-messages />

        <div class="card p-3 mx-auto mt-3" style="width: 18em; min-width:50%;">
            @if ($article->directory)
                <img src="{{ $article->directory }}/{{ $article->filename }}" class="card-img-top" alt="..."
                    style="height: 200px; object-fit:cover">
            @else
                <img src="{{ asset('assets/noimage.jpg') }}" class="card-img-top" alt="..."
                    style="height: 200px; object-fit:cover">
            @endif



            <form action="{{ route('article.update', ['id' => $article->id]) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <br>
                <div class="mb-3">
                    <select class="form-select" aria-label="Default select example" name="category_id">

                        <option disabled>Select Category</option>
                        @foreach ($categories as $category)
                            @if ($article->category_id == $category->id)
                                <option selected value="{{ $category->id }}">
                                    {{ $category->name }}</option>
                            @else
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <input class="form-control" type="text" name="name" id="name" value="{{ $article->name }}">
                </div>
                <div class="mb-3">
                    <input class="form-control" type="text" name="description" id="description"
                        value="{{ $article->description }}">

                </div>

                <input class="form-control" type="file" name="image" accept="image/*"><br>

                <input class="btn btn-primary ct-btn-primary rounded-pill" type="submit" value="Update">
            </form>

        </div>


    </div>
@endsection
