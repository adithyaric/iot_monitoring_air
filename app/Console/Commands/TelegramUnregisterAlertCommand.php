<?php

namespace App\Console\Commands;

use App\Models\TelegramUser;
use Telegram\Bot\Commands\Command;

class TelegramUnregisterAlertCommand extends Command
{
    protected string $name = 'leave_alert';
    protected string $description = 'Unregister as critical alert recipients';

    public function handle()
    {
        $update = $this->getUpdate();
        $userId = $update->message->from->id;
        $chatId = $update->message->chat->id;
        
        $telegramUser = TelegramUser::query()->where('user_id', strval($userId))->where('chat_id', strval($chatId))->first();
        
        if (is_null($telegramUser)) {
            $this->replyWithMessage([
                'text' => "You're not one of the critical alerts recipients!"
            ]);
        } else {
            $telegramUser->status = TelegramUser::STATUS_LEAVE;
            $telegramUser->save();

            $this->replyWithMessage([
                'text' => "You won't receive any the critical alerts anymore!"
            ]);
        }
    }
}
