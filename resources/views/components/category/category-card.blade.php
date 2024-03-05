<div class="col-sm-4 mt-3">
    <div class="card"">
        <div class="card-body">
            <h5 class="card-title">{{ $category->category_name }}</h5>
        </div>
        <div class="card-body">
            <a href="{{ route('category.show', ['id' => $category]) }}"
                class="btn btn-primary ct-btn-primary rounded-pill">Details</a>
        </div>
    </div>
</div>
