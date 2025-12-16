<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\RecommendationService;

class RecommendationController extends Controller
{
    public function personalized(Request $request, RecommendationService $service)
    {
        
        
        
        // base weights (sama spt. frontend)
        $baseWeights = [
            'mie' => 0.9,
            'beras' => 1.2,
            'telur' => 1.0,
            'gula' => 0.9,
            'ayam' => 1.3,
            'sapi' => 1.5,
        ];

        $user = $request->user();
        

        $preference = $service->getUserCategoryPreference($user->id);
        $finalWeights = $service->applyPersonalizedWeights($baseWeights, $preference);

        return response()->json([
            'weights' => $finalWeights,
            'preference' => $preference,
            'mode' => 'personalized',
            
        ]);
    }
}
