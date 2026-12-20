<?php

namespace App\Http\Controllers\UiApi;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexUsersRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Services\MyBlog\MyBlogApiClient;

class UserController extends Controller
{
    use ProxiesApi;

    public function __construct(private readonly MyBlogApiClient $client)
    {
    }

    public function index(IndexUsersRequest $request)
    {
        $data = $request->validated();
        $query = array_filter([
            'q' => $data['q'] ?? null,
            'status_id' => isset($data['status_id']) ? (int) $data['status_id'] : null,
            'page' => isset($data['page']) ? (int) $data['page'] : null,
        ], fn ($value) => $value !== null && $value !== '');

        return $this->proxy(fn () => $this->client->get('/users', $query));
    }

    public function options()
    {
        return $this->proxy(fn () => $this->client->get('/users/options'));
    }

    public function show(string $id)
    {
        return $this->proxy(fn () => $this->client->get('/users/'.$id));
    }

    public function store(StoreUserRequest $request)
    {
        return $this->proxy(fn () => $this->client->post('/users', $this->payload($request->validated())), 201);
    }

    public function update(UpdateUserRequest $request, string $id)
    {
        return $this->proxy(fn () => $this->client->put('/users/'.$id, $this->payload($request->validated())));
    }

    public function destroy(string $id)
    {
        return $this->proxy(fn () => $this->client->delete('/users/'.$id), 204);
    }

    private function payload(array $data): array
    {
        return [
            'name' => $data['name'],
            'email' => $data['email'],
            'statusId' => isset($data['statusId']) ? (int) $data['statusId'] : null,
        ];
    }
}
