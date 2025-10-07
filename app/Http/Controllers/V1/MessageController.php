<?php

namespace App\Http\Controllers\V1;

use App\Enums\MessageChannel;
use App\Http\Controllers\Controller;
use App\Http\Requests\DispatchMessageRequest;
use App\Http\Requests\IndexMessageRequest;
use App\Http\Requests\StoreMessageRequest;
use App\Http\Resources\MessageCollection;
use App\Http\Resources\MessageItem;
use App\Services\MessageService;
use Illuminate\Http\JsonResponse;

class MessageController extends Controller
{
    public function __construct(
        protected MessageService $message_service
    ) {}

    /**
     * @OA\Get(
     *     path="/api/v1/messages",
     *     tags={"Messages"},
     *     summary="Get list of messages",
     *     description="Returns paginated list of messages",
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page",
     *         required=false,
     *         @OA\Schema(type="integer", example=15)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", ref="#/components/schemas/MessageCollection")
     *         )
     *     )
     * )
     */
    public function index(IndexMessageRequest $request): JsonResponse
    {
        $per_page = $request->get('per_page', config('paginate.per_page'));

        $messages = $this->message_service->getMessages($per_page);

        return response()->json([
            'data' => new MessageCollection($messages),
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/messages/{id}",
     *     tags={"Messages"},
     *     summary="Get message by ID",
     *     description="Returns a single message",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Message ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", ref="#/components/schemas/MessageItem")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Message not found")
     * )
     */
    public function show(int $id): JsonResponse
    {
        $message = $this->message_service->getMessage($id);

        return response()->json([
            'data' => new MessageItem($message),
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/messages",
     *     tags={"Messages"},
     *     summary="Create new message",
     *     description="Creates a new message",
     *     requestBody={"$ref": "#/components/requestBodies/StoreMessageRequest"},
     *     @OA\Response(
     *         response=201,
     *         description="Message created successfully",
     *         @OA\JsonContent(allOf={
     *             @OA\Schema(@OA\Property(property="success", type="boolean", example=true)),
     *             @OA\Schema(@OA\Property(property="message", type="string", example="Message created successfully")),
     *             @OA\Schema(@OA\Property(property="data", ref="#/components/schemas/MessageItem"))
     *         })
     *     ),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(StoreMessageRequest $request): JsonResponse
    {
        $message = $this->message_service->createMessage($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Message created successfully',
            'data' => new MessageItem($message),
        ], 201);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/messages/dispatch",
     *     tags={"Messages"},
     *     summary="Dispatch message to users",
     *     description="Queue message dispatch to specified users or all users with the channel",
     *     requestBody={"$ref": "#/components/requestBodies/DispatchMessageRequest"},
     *     @OA\Response(
     *         response=200,
     *         description="Message dispatch queued successfully",
     *         @OA\JsonContent(allOf={
     *             @OA\Schema(@OA\Property(property="success", type="boolean", example=true)),
     *             @OA\Schema(@OA\Property(property="message", type="string", example="Message dispatch queued successfully")),
     *             @OA\Schema(@OA\Property(property="users_count", type="integer", example=5)),
     *             @OA\Schema(@OA\Property(property="channel", type="string", example="email"))
     *         })
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad request",
     *         @OA\JsonContent(allOf={
     *             @OA\Schema(@OA\Property(property="success", type="boolean", example=false)),
     *             @OA\Schema(@OA\Property(property="message", type="string", example="No users found for the specified channel"))
     *         })
     *     ),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function dispatch(DispatchMessageRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $result = $this->message_service->dispatchMessage(
            $validated['message_id'],
            $validated['user_ids'] ?? null,
            MessageChannel::from($validated['channel'])
        );
        $status_code = $result['success'] ? 200 : 400;

        return response()->json($result, $status_code);
    }
}
