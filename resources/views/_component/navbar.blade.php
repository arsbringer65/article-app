<nav class="navbar navbar-expand-sm ct-bg-color-dark">
    <div class="container-fluid">
        <ul class="navbar-nav">


            @if (auth()->user())
                <li class="nav-item">
                    <a class="nav-link active ct-txt-color-light" href="{{ route('articles') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link ct-txt-color-light" href="{{ route('profile.show') }}">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link ct-txt-color-light" href="{{ route('categories') }}">Category</a>
                </li>
                <li class="nav-item m-auto ">
                    <form action="{{ route('auth.logout') }}" method="POST">
                        @csrf
                        <button class="text-white border border-0 bg-transparent" type="submit">Logout</button>
                    </form>
                </li>
            @endif


        </ul>
        <ul class="navbar-bar">

        </ul>

    </div>
</nav>
