<?php
namespace App\Services;

use  Illuminate\Support\Facades\Http;

class ApiRequestService
{

    public function send(array $data)
    {
        $start = microtime(true);

        $request = Http::withHeaders($data['headers'] ?? []);

        $response = $request->send(
            $data['method'],
            $data['url'],
            [
                'json' => $data['body'] ?? [],
            ]
        );

        $time = microtime(true) - $start;

        return [
            'status' => $response->status(),
            'data'   => $response->json(),
            'time'   => $time,
        ];
    }

}
