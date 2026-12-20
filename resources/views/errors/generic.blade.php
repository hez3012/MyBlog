@extends('errors.status')

@section('code', (string) $status)
@section('tone', $status >= 500 ? 'danger' : 'warning')
@section('title', $title)
@section('message', $message)
