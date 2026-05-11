<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UiComponentResource;
use App\Support\Ui\ComponentSchema;
use Illuminate\Http\JsonResponse;

class UiSchemaController extends Controller
{
    public function mobileHome(): JsonResponse
    {
        return response()->json([
            'screen' => 'home',
            'version' => '1.0.0',
            'components' => UiComponentResource::collection(ComponentSchema::mobileHomeFeed()),
        ]);
    }

    public function components(): JsonResponse
    {
        $components = [
            ComponentSchema::make('banner', ['title' => 'Generic Banner', 'theme' => 'primary']),
            ComponentSchema::make('coupon', ['code' => 'SAVE10', 'description' => 'Save on your next load']),
            ComponentSchema::make('cardList', ['title' => 'Suggested Routes', 'items' => []]),
        ];

        return response()->json([
            'version' => '1.0.0',
            'components' => UiComponentResource::collection($components),
        ]);
    }
}
