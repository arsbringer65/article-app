{{-- @dd(auth()->user()) --}}
@extends('_layout.app')
@section('title', 'List of users')
@section('content')

    <div>
        <div class="d-flex justify-content-between mb-3">
            <h1 class="mr-auto">@yield('title')</h1>
            <button type="button" class="btn btn-primary ct-btn-primary ct-bg-color-dark rounded-pill w-25"
                onclick="location.href='{{ route('user.create') }}'">Create</button>
        </div>
        <x-messages />


        {{-- <h3><a href="{{ route('article.create') }}">Create Article</a></h3> --}}
        <div class="row">


            @if ($users->count() <= 0)
                <p>No user yet.</p>
            @endif
            {{-- @foreach ($users as $user)
                <x-user.user-card :user="$user" />
            @endforeach --}}

            <div class="card">
                <table class="table table-borderless">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col">Date Created</th>
                            <th scope="col">Action </th>
                        </tr>
                    </thead>
                    <tbody class="p-3">
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->firstname }} {{ $user->lastname }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role->name }}</td>
                                <td>{{ $user->created_at->format('M d, y') }}</td>
                                <td>
                                    {{-- <a href="{{ route('user.edit', ['id' => $user]) }}"
                                        class="btn btn-primary ct-btn-primary rounded-pill">Edit</a> --}}
                                    <form class="d-inline" action="{{ route('user.delete', ['id' => $user]) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-primary bg-danger rounded-circle" type="submit"><i
                                                class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>


    </div>

    {{-- @include('_component.messages') --}}

@endsection
