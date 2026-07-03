<?php

declare(strict_types=1);

namespace Interview\LaravelClientNotes\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Interview\LaravelClientNotes\Models\Client;
use Interview\LaravelClientNotes\Models\ClientNote;
use Interview\LaravelClientNotes\Tests\TestCase;

final class ClientNoteApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_only_notes_for_the_route_client_ordered_newest_first(): void
    {
        $client = Client::query()->create(['name' => 'Client A']);
        $otherClient = Client::query()->create(['name' => 'Client B']);

        ClientNote::query()->create([
            'client_id' => $client->id,
            'title' => 'Older note',
            'created_at' => now()->subDay(),
            'updated_at' => now()->subDay(),
        ]);
        ClientNote::query()->create([
            'client_id' => $otherClient->id,
            'title' => 'Other client note',
        ]);
        ClientNote::query()->create([
            'client_id' => $client->id,
            'title' => 'Newer note',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->getJson("/api/clients/{$client->id}/notes")
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.title', 'Newer note')
            ->assertJsonPath('data.1.title', 'Older note');
    }

    public function test_it_creates_a_note_for_the_route_client_and_ignores_submitted_client_id(): void
    {
        $client = Client::query()->create(['name' => 'Client A']);
        $otherClient = Client::query()->create(['name' => 'Client B']);

        $this->postJson("/api/clients/{$client->id}/notes", [
            'client_id' => $otherClient->id,
            'title' => ' Launch checklist ',
            'body' => 'Review before launch.',
            'due_date' => '2026-02-01',
        ])
            ->assertCreated()
            ->assertJsonPath('data.client_id', $client->id)
            ->assertJsonPath('data.title', 'Launch checklist')
            ->assertJsonPath('data.body', 'Review before launch.')
            ->assertJsonPath('data.due_date', '2026-02-01')
            ->assertJsonPath('data.is_resolved', false);

        $this->assertDatabaseHas('client_notes', [
            'client_id' => $client->id,
            'title' => 'Launch checklist',
        ]);
        $this->assertDatabaseMissing('client_notes', [
            'client_id' => $otherClient->id,
            'title' => 'Launch checklist',
        ]);
    }

    public function test_it_validates_create_payloads(): void
    {
        $client = Client::query()->create(['name' => 'Client A']);

        $this->postJson("/api/clients/{$client->id}/notes", [
            'title' => '',
            'due_date' => '01-02-2026',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'due_date']);
    }

    public function test_it_updates_only_notes_owned_by_the_route_client(): void
    {
        $client = Client::query()->create(['name' => 'Client A']);
        $otherClient = Client::query()->create(['name' => 'Client B']);
        $note = ClientNote::query()->create([
            'client_id' => $client->id,
            'title' => 'Initial title',
        ]);
        $otherNote = ClientNote::query()->create([
            'client_id' => $otherClient->id,
            'title' => 'Other title',
        ]);

        $this->patchJson("/api/clients/{$client->id}/notes/{$note->id}", [
            'title' => 'Updated title',
            'is_resolved' => true,
        ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Updated title')
            ->assertJsonPath('data.is_resolved', true);

        $this->patchJson("/api/clients/{$client->id}/notes/{$otherNote->id}", [
            'title' => 'Should not update',
        ])->assertNotFound();

        $this->assertDatabaseHas('client_notes', [
            'id' => $otherNote->id,
            'title' => 'Other title',
        ]);
    }
}
