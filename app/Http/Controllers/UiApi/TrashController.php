<?php

namespace App\Http\Controllers\UiApi;

use App\Http\Controllers\Controller;
use App\Services\MyBlog\MyBlogApiClient;

class TrashController extends Controller
{
    use ProxiesApi;

    public function __construct(private readonly MyBlogApiClient $client)
    {
    }

    public function users()
    {
        return $this->proxy(fn () => $this->client->get('/trash/users'));
    }

    public function blogs()
    {
        return $this->proxy(fn () => $this->client->get('/trash/blogs'));
    }

    public function restoreUser(string $id)
    {
        return $this->proxy(fn () => $this->client->postAction('/trash/users/'.$id.'/restore'));
    }

    public function restoreBlog(string $id)
    {
        return $this->proxy(fn () => $this->client->postAction('/trash/blogs/'.$id.'/restore'));
    }

    public function destroyUser(string $id)
    {
        return $this->proxy(fn () => $this->client->delete('/trash/users/'.$id), 204);
    }

    public function destroyBlog(string $id)
    {
        return $this->proxy(fn () => $this->client->delete('/trash/blogs/'.$id), 204);
    }
}
