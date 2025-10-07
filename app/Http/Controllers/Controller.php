<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="Queue Messenger API",
 *     description="API for message broadcasting system with Email and Telegram channels",
 *     @OA\Contact(
 *         email="admin@example.com"
 *     )
 * )
 *
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="Local development server"
 * )
 *
 * @OA\Tag(
 *     name="Messages",
 *     description="Operations about messages"
 * )
 */
abstract class Controller
{
    //
}
