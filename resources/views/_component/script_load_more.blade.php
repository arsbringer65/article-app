<script>
    let page = 0;
    let isLoading = false;
    let searchQuery = '';
    let categoryFilter = ''

    document.addEventListener('DOMContentLoaded', function() {
        loadArticles()
        window.addEventListener('scroll', handleScroll);
    }); 
    // document.addEventListener('DOMContentLoaded', function() {
    //     loadArticles()
    // }); 
    document.getElementById('search-input').addEventListener('input', handleSearchInputChange);
    document.getElementById('category-input').addEventListener('change', handleCategoryInputChange);

    function handleScroll() {
        if (isLoading) return; // Do not trigger multiple requests while loading
        // if(!isLoading){
        //     document.getElementById('loading-spinner').classList.add('d-none');
        // }

        if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 300) {
            console.log(searchQuery)
        console.log(categoryFilter)
        console.log(page)
            loadMoreArticles();
        }
    }

    function handleSearchInputChange(event) {
        page = 0
        searchQuery = event.target.value; // Update search query variable
        // console.log(searchQuery)
        loadArticles()
    }

    

    function handleCategoryInputChange(event) {
        page = 0
        categoryFilter = event.target.value; // Update search query variable
        // console.log(categoryFilter)
        loadArticles()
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
                    if (html.trim() === '') {
                    // Display message when there are no more articles to load
                    document.getElementById('articles-container').innerHTML = '<p>No more articles to load</p>';
                } else {
                    // Append articles to the container
                    document.getElementById('articles-container').insertAdjacentHTML('beforeend', html);
                }
                isLoading = false;
                document.getElementById('loading-spinner').classList.add('d-none');
                });
        }, 500);
    }
    function loadArticles() {
        isLoading = true;
        document.getElementById('loading-spinner').classList.remove('d-none');
        setTimeout(() => {
            fetch(
                    `/article/load-more?page=${++page}&search=${encodeURIComponent(searchQuery)}&category=${encodeURIComponent(categoryFilter)}`
                )
                .then(response => response.text())
                .then(html => {
                    // document.getElementById('articles-container').insertAdjacentHTML('beforeend', html);
                    document.getElementById('articles-container').innerHTML = html;
                    isLoading = false;
                });
        }, 500);
    }
</script>