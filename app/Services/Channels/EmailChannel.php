<?php

namespace App\Services\Channels;

use App\Interfaces\MessageChannelInterface;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailChannel implements MessageChannelInterface
{

    /**
     * @param User $user
     * @param Message $message
     * @return bool
     */
    public function send(User $user, Message $message): bool
    {
        try {
            if (!$this->canSend($user)) {
                Log::warning("User {$user->id} does not have email address");
                return false;
            }

            Mail::raw($message->body, function ($mail_message) use ($user, $message) {
                $mail_message->to($user->email);

                if ($message->subject) {
                    $mail_message->subject($message->subject);
                } else {
                    $mail_message->subject('Новое сообщение');
                }
            });
            Log::info("Email sent successfully to user {$user->id} ({$user->email})");
            return true;
        } catch (\Exception $exception) {
            Log::error("Failed to send email to user {$user->id}: " . $exception->getMessage());
            return false;
        }
    }

    /**
     * @param User $user
     * @return bool
     */
    public function canSend(User $user): bool
    {
        return !empty($user->email);
    }
}
