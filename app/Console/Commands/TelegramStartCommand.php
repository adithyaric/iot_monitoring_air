<?php

namespace App\Console\Commands;

use Telegram\Bot\Commands\Command;

class TelegramStartCommand extends Command
{
    protected string $name = 'start';
    protected string $description = 'Start to connect with Siwalet Telegram Bot';

    public function handle()
    {
        $this->replyWithMessage([
            'text' => "You're connected to Siwalet Telegram Bot!",
        ]);
    }
}
