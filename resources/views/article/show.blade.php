@extends('_layout.app')

@section('title', 'Article Details')

@section('content')

    <h1>Details</h1>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $article->name }}</h5>
            <p class="card-text">{{ $article->description }}</p>
            <a href="{{ route('article.edit', ['id' => $article]) }}"
                class="btn btn-primary ct-btn-primary rounded-pill">Edit</a>
            <a href="{{ route('articles') }}" class="btn btn-primary ct-btn-primary rounded-pill">Back</a>
            <form class="d-inline" action="{{ route('article.delete', ['id' => $article]) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-primary bg-danger rounded-circle" type="submit"><i class="bi bi-trash"></i></button>
            </form>

        </div>
        <img src="{{ $article->image }}" class="card-img-top" alt="...">
    </div>





@endsection
