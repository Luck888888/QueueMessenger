<?php

namespace App\Interfaces;

use App\Models\Message;
use Illuminate\Pagination\LengthAwarePaginator;

interface MessageServiceInterface
{
    /**
     *
     * @param int $per_page
     * @return LengthAwarePaginator
     */
    public function getMessages(int $per_page): LengthAwarePaginator;

    /**
     *
     * @param int $id
     * @return Message
     */
    public function getMessage(int $id): Message;

    /**
     *
     * @param array $data
     * @return Message
     */
    public function createMessage(array $data): Message;

    /**
     *
     * @param int $message_id
     * @param array|null $user_ids
     * @param string $channel
     * @return array
     */
    public function dispatchMessage(int $message_id, ?array $user_ids, string $channel): array;
}
