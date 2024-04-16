@extends('_layout.app')

@section('title', 'Edit Profile:')

@section('content')
    {{-- @dd($user) --}}
    <div>
        <div class="d-flex justify-content-between">
            <h1>@yield('title') {{ $user->name }}</h1>
            <input class="btn btn-primary ct-btn-secondary rounded-pill w-25" type="button" value="Back"
                onclick="location.href='{{ route('profile.show', ['id' => $user]) }}'" />
        </div>

        <x-messages />

        <div class="card p-3 mx-auto mt-3" style="width: 18em; min-width:50%;">
            {{-- @if ($user->directory)
                <img src="{{ $user->directory }}/{{ $user->filename }}" class="card-img-top" alt="..."
                    style="height: 200px; object-fit:cover">
            @else
                <img src="{{ asset('assets/noimage.jpg') }}" class="card-img-top" alt="..."
                    style="height: 200px; object-fit:cover">
            @endif --}}



            <form action="{{ route('profile.update', ['id' => $user->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <br>
                {{-- <div class="mb-3">
                    <select class="form-select" aria-label="Default select example" name="category_id">

                        <option disabled>Select Category</option>
                        @foreach ($categories as $category)
                            @if ($user->category_id == $category->id)
                                <option selected value="{{ $category->id }}">
                                    {{ $category->name }}</option>
                            @else
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div> --}}

                <div class="mt-3 mb-3">
                    <select class="form-select" aria-label="Default select example" name="province" id="province">
                        <option disabled>Select Province</option>
                        @foreach ($states->data->states as $province)
                            @if ($user->province != null && $user->province == $province->name)
                                <option selected value="{{ $province->name }}">{{ $province->name }}</option>
                            @else
                                <option value="{{ $province->name }}">{{ $province->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="mt-3 mb-3" id="cityDropdownContainer" 
                style="display: none;"
                {{-- style={{ $user->city ? 'display: block;' : 'display: none;' }} --}}
                >
                    <select class="form-select" aria-label="Default select example" name="city" id="city" required>
                        {{-- <option disabled>Select City</option> --}}
                        @if ($user->city == $user->city && $user->city != null)
                            <option selected value="{{ $user->city }}">{{ $user->city }}</option>
                        @else
                            <option selected disabled>Select City</option>
                        @endif

                    </select>
                </div>

                <div class="mb-3">
                    <input class="form-control" type="text" name="firstname" id="firstname"
                        value="{{ $user->firstname }}">
                </div>
                <div class="mb-3">
                    <input class="form-control" type="text" name="middlename" id="middlename"
                        value="{{ $user->middlename }}">
                </div>
                <div class="mb-3">
                    <input class="form-control" type="text" name="lastname" id="lastname"
                        value="{{ $user->lastname }}">
                </div>

                {{-- <input class="form-control" type="file" name="image" accept="image/*"><br> --}}

                <input class="btn btn-primary ct-btn-primary rounded-pill" type="submit" value="Update">
            </form>

        </div>


    </div>

    @include('_component.script_load_cities')
@endsection
