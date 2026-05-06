<?php
namespace App\Services;

use  Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
class ApiRequestService
{

    public function send(array $data)
    {
        $start = microtime(true);

        try{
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


        switch($status)
        {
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


        return [
            'success' => $response->successful(),
            'status' => $response->status(),
            'message' => $message,
            'data'   => $response->json(),
            'time'   => $time,
        ];

        }catch(\Exception $e)
        {
            $time = microtime(true) - $start;
            return [
            'success' => false,
            'status' => 503,
            'message' => 'Unable to connect to external API',
            'data'   => null,
            'time'   => $time,
            
        ];
            
        }
    }

}
