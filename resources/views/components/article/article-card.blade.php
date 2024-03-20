<div class="col-sm-4 mt-3">
    <div class="card mb-3" style="max-width: 540px;">
        <div class="row g-0">
            <div class="col-md-4">
                @if ($article->directory)
                    <img src="{{ $article->directory }}/{{ $article->filename }}" class="card-img-top" alt="..."
                        style="height: 200px; object-fit:cover">
                @else
                    <img src="{{ asset('assets/noimage.jpg') }}" class="card-img-top" alt="..."
                        style="height: 200px; object-fit:cover">
                @endif
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title">{{ Str::limit($article->name, 20) }}</h5>
                    <p class="card-text">{{ Str::limit($article->description, 30) }}</p>
        
                </div>
                <div class="card-body">
                    <p>{{ $article->category->name }}</p>
                    <a href="{{ route('article.show', ['id' => $article]) }}"
                        class="btn btn-primary ct-btn-secondary rounded-pill">Details</a>
                </div>
            </div>
        </div>


        
    </div>
</div>
