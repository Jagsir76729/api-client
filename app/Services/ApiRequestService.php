<?php
namespace App\Services;

use App\Models\ApiRequest;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class ApiRequestService
{

    public function send(array $data)
    {
        $start = microtime(true);

        try {
            $request = Http::timeout(5)->withHeaders($data['headers'] ?? []);

            $response = $request->send(
                $data['method'],
                $data['url'],
                [
                    'json' => $data['body'] ?? [],
                ]
            );

            $time = microtime(true) - $start;

            $status = $response->status();

            switch ($status) {
                case 404:
                    $message = "Resource not found";
                    break;
                case 500:
                    $message = "External server error";
                    break;
                case 408:
                    $message = "Request timeout";
                    break;
                case 503:
                    $message = "Unable to connect to external API";
                    break;
                default:
                    $message = 'Success';
            }

            $response = [
                'success' => $response->successful(),
                'status'  => $response->status(),
                'message' => $message,
                'data'    => $response->json(),
                'time'    => $time,
            ];

            $responseData = [
                 ...$data,
                'response'      => $response['data'],
                'status_code'   => $response['status'],
                'response_time' => $response['time'],
                'success'       => $response['success'],
                'message'       => $response['message'],
            ];

            $this->saveHistory($responseData);

            return $response;

        } catch (ConnectionException $e) {
            $time = microtime(true) - $start;
            return [
                'success' => false,
                'status'  => 503,
                'message' => 'Unable to connect to external API',
                'data'    => null,
                'time'    => $time,

            ];

        }
    }

    public function saveHistory($data)
    {
        ApiRequest::create($data);
    }

    public function getHistory($request)
    {
        $query = ApiRequest::query();
        if ($request->boolean('latest')) {
            $query->latest()->first();
        }
        
        return $query->get();
    }

}
