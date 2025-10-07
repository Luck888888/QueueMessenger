<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\RequestBody(
 *     request="StoreMessageRequest",
 *     description="Create message request",
 *     required=true,
 *     @OA\MediaType(
 *         mediaType="application/x-www-form-urlencoded",
 *         @OA\Schema(
 *             required={"body"},
 *             @OA\Property(property="subject", type="string", example="Welcome Message", nullable=true, description="Message subject"),
 *             @OA\Property(property="body", type="string", example="Welcome to our platform!", description="Message body")
 *         )
 *     )
 * )
 */
class StoreMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'subject' => 'nullable|string',
            'body' => 'required|string',
        ];
    }
}
