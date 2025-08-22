<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWebhookRequest;
use App\Http\Requests\UpdateWebhookRequest;
use App\Models\Webhook;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WebhookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $webhooks = Webhook::query()
            ->withCount([
                'conversations as total_conversations' => function ($query) {
                    $query->where('created_at', '>', now()->subWeek());
                },
                'conversations as failed_conversations' => function ($query) {
                    $query->where(function ($q) {
                        $q->whereNull('http_status')
                            ->orWhereNotBetween('http_status', [200, 299]);
                    })
                        ->where('created_at', '>', now()->subWeek());
                },
            ])
            ->latest()
            ->paginate();

        return view('webhooks.index', [
            'webhooks' => $webhooks,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('webhooks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWebhookRequest $request): RedirectResponse
    {
        Webhook::create($request->validated());

        return to_route('webhooks.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Webhook $webhook): View
    {
        $webhook->load(['conversations' => function ($query) {
            $query->with('notification')
                ->recent()
                ->latest();
        }]);

        return view('webhooks.show', ['webhook' => $webhook]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateWebhookRequest $request, Webhook $webhook): RedirectResponse
    {
        $webhook->update($request->validated());

        return to_route('webhooks.show', $webhook);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Webhook $webhook): RedirectResponse
    {
        $webhook->delete();

        return to_route('webhooks.index');
    }

    public function enable(Webhook $webhook): RedirectResponse
    {
        $webhook->update(['is_active' => true]);

        return to_route('webhooks.show', $webhook);
    }

    public function disable(Webhook $webhook): RedirectResponse
    {
        $webhook->update(['is_active' => false]);

        return to_route('webhooks.show', $webhook);
    }

    public function reveal(Webhook $webhook): JsonResponse
    {
        return response()->json([
            'secret_key' => $webhook->secret_key,
        ]);
    }

    public function expire(Webhook $webhook): RedirectResponse
    {
        $webhook->secrets()
            ->whereNull('expires_at')
            ->update(['expires_at' => now()]);

        $webhook->generateSecret();

        return to_route('webhooks.show', $webhook);
    }
}
