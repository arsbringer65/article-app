<nav class="navbar navbar-expand-lg bg-body-tertiary rounded ct-bg-color-dark" aria-label="Thirteenth navbar example">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample11"
            aria-controls="navbarsExample11" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list text-light fs-1"></i>
        </button>
        <a class="navbar-brand col-lg-3 me-0 mx-auto text-light" href="{{ route('articles') }}">Article Management</a>

        <div class="collapse navbar-collapse d-lg-flex" id="navbarsExample11">
            {{-- <a class="navbar-brand col-lg-3 me-0" href="{{ route('articles') }}">Article Management</a> --}}
            <ul class="navbar-nav col-lg-6 justify-content-lg-center">
                @auth
                    <li class="nav-item">
                        <a class="nav-link active ct-txt-color-light" href="{{ route('articles') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active ct-txt-color-light" href="{{ route('my.articles') }}">My Articles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link ct-txt-color-light" href="{{ route('profile.show') }}">Profile</a>
                    </li>
                    @if (auth()->user()->role_id == 2)
                        <li class="nav-item">
                            <a class="nav-link ct-txt-color-light" href="{{ route('categories') }}">Category</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link ct-txt-color-light" href="{{ route('users') }}">Users</a>
                        </li>
                    @endif

                </ul>
                <div class="d-lg-flex col-lg-3 justify-content-lg-end">
                    <form action="{{ route('auth.logout') }}" method="POST">
                        @csrf
                        <button class="border-0 ct-bg-color-dark text-white" type="button" data-bs-toggle="modal"
                            data-bs-target="#logout">Logout</button>

                        <!-- Modal -->
                        <div class="modal fade" id="logout" tabindex="-1" aria-labelledby="logout" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="logout">Logout</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Do you wish to Log-out? Do you?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary ct-btn-primary">Confirm</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

            @endauth
        </div>
    </div>
</nav>
