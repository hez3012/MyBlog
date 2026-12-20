@extends('layouts.app')

@section('title', 'New blog · ' . config('app.name', 'MyBlog'))
@section('page', 'blog-form')

@section('content')
    @include('blogs.partials.page', [
        'mode' => 'create',
        'blogId' => null,
        'heading' => 'Create blog',
        'subtitle' => 'Write a new post for MyBlog.',
        'submitLabel' => 'Publish blog',
    ])
@endsection
