<div class="col-sm-4 mt-3">
    <div class="card">
        @if ($article->directory)
            <img src="{{ $article->directory }}/{{ $article->filename }}" class="card-img-top" alt="..."
                style="height: 200px; object-fit:cover">
        @else
            <img src="{{ asset('assets/noimage.jpg') }}" class="card-img-top" alt="..."
                style="height: 200px; object-fit:cover">
        @endif

        <div class="card-body">
            <h5 class="card-title">{{ $article->name }}</h5>
            <p class="card-text">{{ Str::limit($article->description, 50) }}</p>

        </div>
        <div class="card-body">
            <p>{{ $article->category->name }}</p>
            <a href="{{ route('article.show', ['id' => $article]) }}"
                class="btn btn-primary ct-btn-secondary rounded-pill">Details</a>
        </div>
    </div>
</div>
