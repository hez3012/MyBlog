<?php

namespace App\Http\Controllers\UiApi;

use App\Http\Controllers\Controller;
use App\Services\MyBlog\MyBlogApiClient;

class ReferenceController extends Controller
{
    use ProxiesApi;

    public function __construct(private readonly MyBlogApiClient $client)
    {
    }

    public function statuses()
    {
        return $this->proxy(fn () => $this->client->get('/statuses'));
    }

    public function categories()
    {
        return $this->proxy(fn () => $this->client->get('/categories'));
    }

    public function tags()
    {
        return $this->proxy(fn () => $this->client->get('/tags'));
    }
}
