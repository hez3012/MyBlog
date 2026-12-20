<?php

namespace App\Http\Controllers;

class UserPageController extends Controller
{
    public function index()
    {
        return view('users.index');
    }

    public function create()
    {
        return view('users.create');
    }

    public function edit(string $id)
    {
        return view('users.edit', ['userId' => (int) $id]);
    }
}
