<div class="col-sm-4 mt-3">
    <div class="card"">
        <img src="{{ $article->image }}" class="card-img-top" alt="...">
        <div class="card-body">
            <h5 class="card-title">{{ $article->name }}</h5>
            <p class="card-text">{{ Str::limit($article->description, 50) }}</p>

        </div>
        <div class="card-body">
            <a href="{{ route('article.show', ['id' => $article]) }}"
                class="btn btn-primary ct-btn-primary rounded-pill">Details</a>
        </div>
    </div>
</div>
