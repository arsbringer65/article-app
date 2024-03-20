{{-- @dd(auth()->user()) --}}
@extends('_layout.app')
@section('title', 'List of Categories')
@section('content')

    <div>
        <div class="d-flex justify-content-between mb-3">
            <h1 class="mr-auto">@yield('title')</h1>
            <button type="button" class="btn btn-primary ct-btn-primary ct-bg-color-dark rounded-pill w-25"
                onclick="location.href='{{ route('category.create') }}'">Create</button>
        </div>
        <x-messages />


        {{-- <h3><a href="{{ route('article.create') }}">Create Article</a></h3> --}}
        <div class="row">


            @if ($categories->count() <= 0)
                <p>No category yet.</p>
            @endif
            {{-- @foreach ($categories as $category)
                <x-category.category-card :category="$category" />
            @endforeach --}}

            <div class="card">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Number of Articles</th>
                            <th scope="col">Date</th>
                            <th scope="col">Action </th>
                        </tr>
                    </thead>
                    <tbody class="p-3">
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $category->name }}</td>
                                {{-- <td>{{ $category->article->count() }}</td> --}}
                                <td>{{ $category->article_count }}</td>
                                <td>{{ $category->created_at->format('M d, y') }}</td>
                                <td>
                                    <a href="{{ route('category.edit', ['id' => $category]) }}"
                                        class="btn btn-primary ct-btn-primary rounded-pill">Edit</a>
                                    <form class="d-inline" action="{{ route('category.delete', ['id' => $category]) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-primary bg-danger rounded-circle" type="submit"><i
                                                class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>


    </div>

    {{-- @include('_component.messages') --}}

@endsection
