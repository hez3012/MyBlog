<?php

namespace App\Http\Controllers\UiApi;

use App\Exceptions\MyBlogApiException;

trait ProxiesApi
{
    protected function proxy(callable $call, int $status = 200)
    {
        try {
            $result = $call();

            return $status === 204
                ? response()->noContent()
                : response()->json(['data' => $result], $status);
        } catch (MyBlogApiException $exception) {
            return $exception->render();
        }
    }
}
