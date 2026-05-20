<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendApiRequest;
use App\Services\ApiRequestService;

class RequestController extends Controller
{

    public function  __construct(protected ApiRequestService $apiRequestService) {}
    public function sendRequest(SendApiRequest $request)
    {
        $valildatedData = $request->validated();

        $result = $this->apiRequestService->send($valildatedData);
        

        return response()->json($result);

    }
}
