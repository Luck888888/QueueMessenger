<?php

namespace App\Interfaces;

use App\Models\Message;
use App\Models\User;

interface MessageChannelInterface
{
    /**
     * @param User $user
     * @param Message $message
     * @return bool
     */
    public function send(User $user, Message $message): bool;

    /**
     * @param User $user
     * @return bool
     */
    public function canSend(User $user): bool;
}
