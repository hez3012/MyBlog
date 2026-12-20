<?php

namespace App\Http\Controllers\UiApi;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Services\MyBlog\MyBlogApiClient;

class CommentController extends Controller
{
    use ProxiesApi;

    public function __construct(private readonly MyBlogApiClient $client)
    {
    }

    public function index(string $blogId)
    {
        return $this->proxy(fn () => $this->client->get('/blogs/'.$blogId.'/comments'));
    }

    public function store(StoreCommentRequest $request, string $blogId)
    {
        $data = $request->validated();
        $payload = [
            'userId' => (int) $data['userId'],
            'body' => $data['body'],
        ];

        return $this->proxy(fn () => $this->client->post('/blogs/'.$blogId.'/comments', $payload), 201);
    }

    public function destroy(string $id)
    {
        return $this->proxy(fn () => $this->client->delete('/comments/'.$id), 204);
    }
}
