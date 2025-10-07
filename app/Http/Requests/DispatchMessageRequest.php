<?php

namespace App\Http\Requests;

use App\Enums\MessageChannel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

/**
 * @OA\RequestBody(
 *     request="DispatchMessageRequest",
 *     description="Dispatch message request",
 *     required=true,
 *     @OA\MediaType(
 *         mediaType="application/x-www-form-urlencoded",
 *         encoding={"user_ids[]": {"explode": true}},
 *         @OA\Schema(
 *             required={"message_id", "channel"},
 *             @OA\Property(property="message_id", type="integer", example=1, description="Message ID to send"),
 *             @OA\Property(property="channel", type="string", enum={"email", "telegram"}, example="email", description="Channel to send message"),
 *             @OA\Property(
 *                 property="user_ids[]",
 *                 type="array",
 *                 @OA\Items(type="integer", example=1),
 *                 description="Array of user IDs. If not provided, message will be sent to all users with the specified channel"
 *             )
 *         )
 *     )
 * )
 */
class DispatchMessageRequest extends FormRequest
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
            'message_id' => 'required|integer|exists:messages,id',
            'channel' => ['required', new Enum(MessageChannel::class)],
            'user_ids' => 'nullable|array|min:1',
            'user_ids.*' => 'integer|exists:users,id',
        ];
    }
}
