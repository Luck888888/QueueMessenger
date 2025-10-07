<?php

namespace App\Http\Resources\Schemas;

/**
 * @OA\Schema(
 *     title="ResourcePaginable",
 *     schema="ResourcePaginable",
 *     description="Pagination meta information",
 *     @OA\Property(property="current_page", type="integer", example=1, description="Current page number"),
 *     @OA\Property(property="from", type="integer", example=1, description="First item number on current page"),
 *     @OA\Property(property="to", type="integer", example=15, description="Last item number on current page"),
 *     @OA\Property(property="last_page", type="integer", example=3, description="Total pages"),
 *     @OA\Property(property="path", type="string", example="http://crm-url/api/v1/messages", description="Base URL"),
 *     @OA\Property(property="per_page", type="integer", example=15, description="Items per page"),
 *     @OA\Property(property="total", type="integer", example=42, description="Total items")
 * )
 */
class ResourcePaginable
{
    // This class is used only for Swagger documentation
}
