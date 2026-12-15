<?php

namespace App\Http\Controllers;

use App\Services\BoardPayload;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class BoardController extends Controller
{
    public function show(BoardPayload $payload): View
    {
        $board = $payload->build();

        return view('board.show', compact('board'));
    }

    public function feed(BoardPayload $payload): JsonResponse
    {
        return response()->json($payload->build());
    }
}
