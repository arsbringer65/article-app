<div>
    <h1>@yield('title') {{ $article->name }}</h1>

    <div class="card">
        <img class="card-img-top" src="{{ $article->image }}" alt="No Image Found" ">

        <form action="{{ route('article.update', ['id' => $article]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <br>
            <div class="mb-3">
                <input class="form-control" type="text" name="name" id="name" value="{{ $article->name }}">
            </div>
            <div class="mb-3">
                <input class="form-control" type="text" name="description" id="description"
                    value="{{ $article->description }}"><br /><br />

            </div>

            {{-- Add file input for image --}}
            <input type="file" name="image" accept="image/*"><br>

            <input type="submit" value="Update">
        </form>
        <div class="card-body">
            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                card's content.</p>
        </div>
    </div>


    <input type="button" value="Back" onclick="location.href='{{ route('article.detail', ['id' => $article]) }}'" />
</div>
