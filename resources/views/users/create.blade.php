@extends('layouts.app')

@section('title', 'Add user · ' . config('app.name', 'MyBlog'))
@section('page', 'user-form')

@section('content')
    @include('users.partials.page', [
        'mode' => 'create',
        'userId' => null,
        'heading' => 'Add user',
        'subtitle' => 'Create a new user account for MyBlog.',
        'submitLabel' => 'Save user',
    ])
@endsection
