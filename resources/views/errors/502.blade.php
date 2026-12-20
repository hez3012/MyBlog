@extends('errors.status')

@section('code', '502')
@section('tone', 'danger')
@section('title', 'MyBlog service unavailable')
@section('message', 'MyBlog could not reach the MyBlog API. Make sure the Spring Boot service is running on port 8080, then try again.')
