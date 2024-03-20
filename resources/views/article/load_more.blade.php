@foreach ($articles as $article)
    <x-article.article-card :article="$article" />
@endforeach
