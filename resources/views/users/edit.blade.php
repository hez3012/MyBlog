@extends('layouts.app')

@section('title', 'Edit user · ' . config('app.name', 'MyBlog'))
@section('page', 'user-form')

@section('content')
    @include('users.partials.page', [
        'mode' => 'edit',
        'userId' => $userId,
        'heading' => 'Edit user',
        'subtitle' => 'Update this user\'s details.',
        'submitLabel' => 'Save changes',
    ])
@endsection
