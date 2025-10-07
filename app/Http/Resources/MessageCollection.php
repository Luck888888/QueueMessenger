<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class MessageCollection extends ResourceCollection
{
    public $collects = MessageItem::class;

    /**
     * @OA\Schema(
     *     title="MessageCollection", schema="MessageCollection",
     *     @OA\Property(
     *      property="data", type="array",
     *      @OA\Items(ref="#/components/schemas/MessageItem")
     *     ),
     *     @OA\Property(property="meta", ref="#/components/schemas/ResourcePaginable")
     * )
     *
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'data' => $this->collection,
            'meta' => get_pagination_meta($this)
        ];
    }
}
