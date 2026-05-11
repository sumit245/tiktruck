<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin array<string, mixed> */
class UiComponentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => $this['type'] ?? null,
            'version' => $this['version'] ?? '1.0.0',
            'props' => $this['props'] ?? [],
            'actions' => $this['actions'] ?? [],
            'meta' => $this['meta'] ?? [],
        ];
    }
}
