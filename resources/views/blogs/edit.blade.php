@extends('layouts.app')

@section('title', 'Edit blog · ' . config('app.name', 'MyBlog'))
@section('page', 'blog-form')

@section('content')
    @include('blogs.partials.page', [
        'mode' => 'edit',
        'blogId' => $blogId,
        'heading' => 'Edit blog',
        'subtitle' => 'Update this post and its tags.',
        'submitLabel' => 'Save changes',
    ])
@endsection
