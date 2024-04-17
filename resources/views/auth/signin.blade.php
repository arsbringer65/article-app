{{-- @dd(auth()->user()) --}}
@extends('_layout.app')

@section('title', 'Signin')

@section('content')
    <div>
        <h1 class="text-center">Login</h1>
        <div class="card p-3 m-auto" style="width: 18em; min-width:50%;">
            <form action="{{ route('auth.login') }}" method="POST">
                @csrf

                <h1 class="h3 mb-3 fw-normal">Please sign in</h1>
                <x-messages />
                <div class="form-floating p-2">
                    <input type="email" class="form-control" id="floatingInput" name="email"
                        placeholder="name@example.com">
                    <label for="floatingInput">Email address</label>
                </div>
                <div class="form-floating p-2 pb-4">
                    <input type="password" class="form-control" id="floatingPassword" name="password"
                        placeholder="Password">
                    <label for="floatingPassword">Password</label>
                </div>
                <button class="w-100 btn btn-lg btn-primary" type="submit">Sign in</button>
            </form>

            <p class="mx-auto">or</p>
            <div class="d-flex mx-auto">
                {{-- <a href="{{ route('github.login') }}">
                    <h1><i class="bi bi-github""></i></h1>
                </a> --}}
                <a href="{{ route('google.login') }}">
                    <h1><i class="bi bi-google"></i></h1>
                </a>
                {{-- <a href="{{ route('tiktok.login') }}"><h1><i class="bi bi-tiktok"></i></h1></a> --}}

            </div>
            {{-- <div class="d-flex mx-auto">
                <a href="{{ route('bitbucket.login') }}">
                    <h1><i class="bi"><svg height="auto" preserveAspectRatio="xMidYMid" width="45px"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="-0.9662264221278978 -0.5824607696358868 257.93281329857973 230.8324730411935">
                                <linearGradient id="a" x1="108.633%" x2="46.927%" y1="13.818%" y2="78.776%">
                                    <stop offset=".18" stop-color="#0052cc" />
                                    <stop offset="1" stop-color="#2684ff" />
                                </linearGradient>
                                <g fill="none">
                                    <path d="M101.272 152.561h53.449l12.901-75.32H87.06z" />
                                    <path
                                        d="M8.308 0A8.202 8.202 0 0 0 .106 9.516l34.819 211.373a11.155 11.155 0 0 0 10.909 9.31h167.04a8.202 8.202 0 0 0 8.201-6.89l34.82-213.752a8.202 8.202 0 0 0-8.203-9.514zm146.616 152.768h-53.315l-14.436-75.42h80.67z"
                                        fill="#2684ff" />
                                    <path
                                        d="M244.61 77.242h-76.916l-12.909 75.36h-53.272l-62.902 74.663a11.105 11.105 0 0 0 7.171 2.704H212.73a8.196 8.196 0 0 0 8.196-6.884z"
                                        fill="url(#a)" />
                                </g>
                            </svg></i></h1>
                </a>
            </div> --}}


            <a href="{{ route('auth.view.register') }}">Don't have an account? Sign up!</a>
        </div>
    </div>

    {{-- @include('_component.messages') --}}
@endsection
