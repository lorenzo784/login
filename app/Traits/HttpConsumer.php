<?php

namespace App\Traits;

use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Pool;

trait HttpConsumer
{
    /*
     * ================
     * FILE RELATED FUNCTIONS
     * ================
     */
    public function getFiles(string $endpoint, Request|null $request, string $name)
    {
        $data = $request?->all() ?? [];


        $callback = function () use ($endpoint, $data) {
            echo Http::api()->get($endpoint, $data)->body();
        };

        return response()->streamDownload($callback, $name);
    }

    /*
     * ================
     * GET METHOD
     * ================
     */
    public function getData(string $endpoint, Request|null $request = null): Response
    {
        $data = $request?->all() ?? [];

        $response = Http::api()
            ->get($endpoint, $data);

        return $response;
    }

    /*
     * ================
     * POST METHOD
     * ================
     */

    public function postData(string $function, Request|null $request): Response
    {
        $builder = Http::api();

        // all images of the request
        $images = $request->allFiles();
        $data = $request->all();

        if (!empty($images)) {
            // don't include files in the post data
            $data = array_diff_key($data, $images);
            foreach ($images as $fileName => $file) {
                $builder->attach($fileName, $file->get(), $file->getFilename());
            }
        }

        $response = $builder->post($function, $data);

        return $response;
    }

    /*
     * ================
     * PUT METHOD
     * ================
     */
    public function putData(string $endpoint, Request|null $request = null): Response
    {
        $data = $request?->all() ?? [];

        $response = Http::api()
            ->put($endpoint, $data);

        return $response;
    }

    /**
     * ================
     * PATCH METHOD
     * ================.
     */
    public function patchData(string $endpoint, Request|null $request = null): Response
    {
        $data = $request?->all() ?? [];

        $response = Http::api()
            ->patch($endpoint, $data);

        return $response;
    }

    /**
     * ================
     * DELETE METHOD
     * ================.
     */
    public function deleteData(string $endpoint, Request|null $request = null): Response
    {
        $data = $request?->all() ?? [];

        $response = Http::api()
            ->delete($endpoint, $data);

        return $response;
    }

    public function poolRequest(array $endpoints): array
    {
        $responses = Http::pool(function (Pool $pool) use ($endpoints) {
            return array_map(fn ($url) => $pool->api()->get($url), $endpoints);
        });

        return $responses;
    }
}