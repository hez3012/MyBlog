<?php

namespace App\Http\Controllers\UiApi;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexBlogsRequest;
use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Services\MyBlog\MyBlogApiClient;

class BlogController extends Controller
{
    use ProxiesApi;

    public function __construct(private readonly MyBlogApiClient $client)
    {
    }

    public function index(IndexBlogsRequest $request)
    {
        $data = $request->validated();
        $query = array_filter([
            'q' => $data['q'] ?? null,
            'author_id' => isset($data['author_id']) ? (int) $data['author_id'] : null,
            'category_id' => isset($data['category_id']) ? (int) $data['category_id'] : null,
            'tag_id' => isset($data['tag_id']) ? (int) $data['tag_id'] : null,
            'page' => isset($data['page']) ? (int) $data['page'] : null,
        ], fn ($value) => $value !== null && $value !== '');

        return $this->proxy(fn () => $this->client->get('/blogs', $query));
    }

    public function show(string $id)
    {
        return $this->proxy(fn () => $this->client->get('/blogs/'.$id));
    }

    public function store(StoreBlogRequest $request)
    {
        return $this->proxy(fn () => $this->client->post('/blogs', $this->payload($request->validated())), 201);
    }

    public function update(UpdateBlogRequest $request, string $id)
    {
        return $this->proxy(fn () => $this->client->put('/blogs/'.$id, $this->payload($request->validated())));
    }

    public function destroy(string $id)
    {
        return $this->proxy(fn () => $this->client->delete('/blogs/'.$id), 204);
    }

    private function payload(array $data): array
    {
        return [
            'userId' => (int) $data['userId'],
            'categoryId' => isset($data['categoryId']) ? (int) $data['categoryId'] : null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'body' => $data['body'],
            'tagIds' => array_map('intval', $data['tagIds'] ?? []),
        ];
    }
}
