@extends('_layout.app')

@section('title', 'Edit Form')

@section('content')
    {{-- @dd($article) --}}
    @include('_component.article.edit-card')

@endsection
