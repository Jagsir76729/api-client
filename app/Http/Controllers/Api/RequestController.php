<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendApiRequest;
use App\Services\ApiRequestService;
use App\Models\ApiRequest;
use Illuminate\Http\Request;

class RequestController extends Controller
{

    public function  __construct(protected ApiRequestService $apiRequestService) {}

    public function index(Request $request)
    {
       return response()->json($this->apiRequestService->getHistory($request));
    }

    public function sendRequest(SendApiRequest $request)
    {
        $valildatedData = $request->validated();

        $result = $this->apiRequestService->send($valildatedData);
        

        return response()->json($result);

    }
}
