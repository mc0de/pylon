<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccessTokenRequest;
use App\Models\User;
use DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Laravel\Sanctum\PersonalAccessToken;

class AccessTokenController extends Controller
{
    public function index(Request $request): View
    {
        $sortable = ['id', 'name', 'last_used_at', 'created_at'];

        $sortBy        = $request->input('sortBy', 'created_at') ?? 'created_at';
        $sortDirection = strtolower($request->input('sortDirection', 'desc') ?? 'desc');
        $sortDirection = in_array($sortDirection, ['asc', 'desc']) ? $sortDirection : 'desc';

        $query = PersonalAccessToken::with('tokenable.owner')
            ->whereHas('tokenable', fn ($q) => $q->apiClient())
            ->when(in_array($sortBy, $sortable), fn ($q) => $q->orderBy($sortBy, $sortDirection));

        return view('tokens.index', ['tokens' => $query->paginate()->withQueryString()]);
    }

    public function store(StoreAccessTokenRequest $request): RedirectResponse
    {
        $name   = $request->validated('name');
        $prefix = str(str()->random(6))->upper();
        $prefix = $prefix . '-' . auth()->id();

        $token = DB::transaction(function () use ($name, $prefix) {
            $user = User::create([
                'created_by'    => auth()->id(),
                'name'          => $name,
                'email'         => $prefix . '@' . str(config('app.name'))->kebab(),
                'password'      => '',
                'is_api_client' => true,
            ]);

            return $user->createToken($name);
        });

        $plainTextToken = $token->plainTextToken;

        return to_route('tokens.index')
            ->with('access_token_created', $plainTextToken);
    }

    public function destroy(PersonalAccessToken $token): RedirectResponse
    {
        DB::transaction(function () use ($token) {
            $user = User::whereHas('tokens', function ($query) use ($token) {
                $query->whereId($token->id);
            })
                ->apiClient()
                ->firstOrFail();

            $token->delete();
            $user->delete();
        });

        return to_route('tokens.index');
    }
}
