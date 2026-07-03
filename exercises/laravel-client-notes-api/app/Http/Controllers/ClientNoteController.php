<?php

declare(strict_types=1);

namespace Interview\LaravelClientNotes\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Interview\LaravelClientNotes\Models\Client;

final class ClientNoteController
{
    public function index(Client $client): JsonResponse
    {
        // TODO: return only this client's notes ordered newest first.
        return response()->json(['data' => []]);
    }

    public function store(Request $request, Client $client): JsonResponse
    {
        // TODO: validate and create a note for the route client.
        return response()->json(['message' => 'Not implemented.'], 501);
    }

    public function update(Request $request, Client $client, string $note): JsonResponse
    {
        // TODO: validate and update only a note owned by the route client.
        return response()->json(['message' => 'Not implemented.'], 501);
    }
}
