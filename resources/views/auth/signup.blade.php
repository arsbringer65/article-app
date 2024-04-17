@extends('_layout.app')

@section('title', 'Signup')

@section('content')
    <div>
        <h1 class="text-center">@yield('title')</h1>
        <div class="card p-3 m-auto" style="width: 18em; min-width:50%;">
            <x-messages />
            <form action="{{ route('auth.register') }}" method="POST">
                @csrf
                <div>
                    <label for="firstname">Firstname: </label>
                    <input class="form-control" type="text" id="firstname" name="firstname">
                </div>
                <div>
                    <label for="middlename">Middlename: </label>
                    <input class="form-control" type="text" id="middlename" name="middlename">
                </div>
                <div>
                    <label for="lastname">Lastname: </label>
                    <input class="form-control" type="text" id="lastname" name="lastname">
                </div>
                <div>
                    <label for="email">Email: </label>
                    <input class="form-control" type="email" id="email" name="email">
                </div>
                {{-- <div class="mt-3 mb-3">
                    <select class="form-select" aria-label="Default select example" name="province" required>
                        <option disabled selected>Select Province</option>
                        @foreach ($states->data->states as $province)
                            <option value="{{ $province->name }}">{{ $province->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mt-3 mb-3">
                    <select class="form-select" aria-label="Default select example" name="province" required>
                        <option disabled selected>Select Province</option>
                        @foreach ($cities->data as $city)
                            <option value="{{ $city }}">{{ $city }}</option>
                        @endforeach
                    </select>
                </div> --}}

                {{-- <div class="mt-3 mb-3">
                    <select class="form-select" aria-label="Default select example" name="province" id="province" required>
                        <option disabled selected>Select Province</option>
                        @foreach ($states->data->states as $province)
                            <option value="{{ $province->name }}">{{ $province->name }}</option>
                        @endforeach
                    </select>
                </div> --}}
                <div class="mt-3 mb-3">
                    <select class="form-select" aria-label="Default select example" name="province" id="province" required>
                        <option disabled selected>Select Province</option>
                    </select>
                </div>
                <div class="mt-3 mb-3" id="cityDropdownContainer" style="display: none;">
                    <select class="form-select" aria-label="Default select example" name="city" id="city" required>
                        <option disabled selected>Select City</option>
                    </select>
                </div>


                <div>
                    <label for="password">Password: </label>
                    <input class="form-control" type="password" id="password" name="password">
                </div>
                <div>
                    <label for="password">Password Comfirmation: </label>
                    <input class="form-control" type="password" id="password_confirmation"
                        name="password_confirmation"><br><br>
                </div>
                <button class="btn btn-primary w-100" type="submit">Sign-Up</button>
            </form>
            <a href="{{ route('auth.view.login') }}">Have an account? Sign-in!</a>
        </div>
    </div>

    @include('_component.script_load_provinces')
    @include('_component.script_load_cities')


@endsection
