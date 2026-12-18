<?php

namespace App\Http\Controllers;

use App\Models\AgeRange;
use App\Models\ShoppingFor;
use App\Models\UserPreferences as UserPreferencesModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserPreferences extends Controller
{
    public function store(Request $request): JsonResponse
    {

//
        $validated = $request->validate([
            'shopping_for' => ['required', 'string', 'in:'.implode(',', array_column(ShoppingFor::cases(), 'value'))],
            'age_range' => ['required', 'string', 'in:'.implode(',', array_column(AgeRange::cases(), 'value'))],
        ]);

        $preferences = UserPreferencesModel::updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated,
        );

        return response()->json($preferences, 201);
    }
}
