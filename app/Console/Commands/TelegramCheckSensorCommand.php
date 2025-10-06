<?php

namespace App\Console\Commands;

use App\Models\Sensor;
use Telegram\Bot\Commands\Command;
use Telegram\Bot\Keyboard\Keyboard;

class TelegramCheckSensorCommand extends Command
{
    protected string $name = 'check';
    protected string $description = 'Check current data for specific sensor';

    public function handle()
    {
        $availableSensors = Sensor::all();

        $keyboard = Keyboard::make()
            ->inline();

        foreach ($availableSensors as $sensor) {
            $keyboard->row([
                Keyboard::inlineButton([
                    'text' => $sensor->name,
                    'callback_data' => 'sensor_' . $sensor->id
                ])
            ]);
        }

        $this->replyWithMessage([
            'text' => 'Choose sensor you wanna to check!',
            'reply_markup' => $keyboard
        ]);
    }
}
