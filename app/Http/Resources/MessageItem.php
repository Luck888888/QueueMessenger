<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     title="MessageItem",
 *     schema="MessageItem",
 *     description="Message resource",
 *     @OA\Property(property="id", type="integer", example=1, description="Message ID"),
 *     @OA\Property(property="subject", type="string", example="Welcome Message", nullable=true, description="Message subject"),
 *     @OA\Property(property="body", type="string", example="Welcome to our platform!", description="Message body")
 * )
 */
class MessageItem extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subject' => $this->subject,
            'body' => $this->body,
        ];
    }
}
