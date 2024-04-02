<script>
    let page = 1;
    let isLoading = false;
    let searchQuery = '';
    let categoryFilter = ''

    document.addEventListener('DOMContentLoaded', function() {
        window.addEventListener('scroll', handleScroll);
    }); 
    document.getElementById('search-input').addEventListener('input', handleSearchInputChange);
    document.getElementById('category-input').addEventListener('input', handleCategoryInputChange);

    function handleScroll() {
        if (isLoading) return; // Do not trigger multiple requests while loading
        // if(!isLoading){
        //     document.getElementById('loading-spinner').classList.add('d-none');
        // }

        if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 300) {
            loadMoreArticles();
        }
    }

    function handleSearchInputChange(event) {
        searchQuery = event.target.value; // Update search query variable
    }

    

    function handleCategoryInputChange(event) {
        categoryFilter = event.target.value; // Update search query variable
    }

    


    // function loadMoreArticles() {
    //     isLoading = true;
    //     document.getElementById('loading-spinner').classList.remove('d-none');
    //     setTimeout(() => {
    //         fetch(`/article/load-more?page=${++page}`)
    //         .then(response => response.text())
    //         .then(html => {
    //             document.getElementById('articles-container').insertAdjacentHTML('beforeend', html);
    //             isLoading = false;
    //         });

    //     }, 500);
    function loadMoreArticles() {
        isLoading = true;
        document.getElementById('loading-spinner').classList.remove('d-none');
        setTimeout(() => {
            fetch(
                    `/article/load-more?page=${++page}&search=${encodeURIComponent(searchQuery)}&category=${encodeURIComponent(categoryFilter)}`
                )
                .then(response => response.text())
                .then(html => {
                    document.getElementById('articles-container').insertAdjacentHTML('beforeend', html);
                    isLoading = false;
                });
        }, 500);
    }
</script>