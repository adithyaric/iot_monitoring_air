<?php

namespace App\Console\Commands;

use App\Models\TelegramUser;
use Telegram\Bot\Commands\Command;

class TelegramRegisterAlertCommand extends Command
{
    protected string $name = 'join_alert';
    protected string $description = 'Register as critical alert recipients';

    public function handle()
    {
        $update = $this->getUpdate();
        $userId = $update->message->from->id;
        $chatId = $update->message->chat->id;

        $telegramUser = TelegramUser::firstOrCreate([
            'user_id' => strval($userId),
            'chat_id' => strval($chatId)
        ], ['status' => TelegramUser::STATUS_JOIN]);

        if ($telegramUser->status != TelegramUser::STATUS_JOIN) {
            $telegramUser->status = TelegramUser::STATUS_JOIN;
            $telegramUser->save();
        }

        $this->replyWithMessage([
            'text' => "You will receive any critical alerts starting now!"
        ]);
    }
}
