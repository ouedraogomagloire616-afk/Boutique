<?php

namespace App\Http\Controllers;

use App\Models\Api;
use Illuminate\Http\Request;

class ApiController extends Controller
{
      protected function success(mixed $data = null, string $message = 'OK', int $status = 200): JsonResponse {
        return response()->json(['success'=>true,'message'=>$message,'data'=>$data], $status);
    }
    protected function error(string $message, int $status = 400): JsonResponse {
        return response()->json(['success'=>false,'message'=>$message,'data'=>null], $status);
    }
    protected function paginated($paginator, string $key = 'items'): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => 'OK',
            'data'    => [
                $key       => $paginator->items(),
                'pagination'=> [
                    'total'        => $paginator->total(),
                    'per_page'     => $paginator->perPage(),
                    'current_page' => $paginator->currentPage(),
                    'last_page'    => $paginator->lastPage(),
                ],
            ],
        ]);
    }
}
