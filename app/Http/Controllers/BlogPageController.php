<?php

namespace App\Http\Controllers;

class BlogPageController extends Controller
{
    public function index()
    {
        return view('blogs.index');
    }

    public function create()
    {
        return view('blogs.create');
    }

    public function show(string $id)
    {
        return view('blogs.show', ['blogId' => (int) $id]);
    }

    public function edit(string $id)
    {
        return view('blogs.edit', ['blogId' => (int) $id]);
    }
}
