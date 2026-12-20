<?php

namespace App\Http\Controllers;

class TrashPageController extends Controller
{
    public function index()
    {
        return view('trash.index');
    }
}
