<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use App\Models\SensorData;
use Illuminate\Http\Request;
use Telegram\Bot\Api;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramController extends Controller
{
    public function handleWebhook(Api $telegram)
    {
        $update = Telegram::commandsHandler(true);

        if ($update->isType('callback_query') && str_starts_with($update->callbackQuery->data, 'sensor_')) {
            $this->handleCallback(
                $telegram,
                $update->callbackQuery->message->chat->id,
                $update->callbackQuery->data
            );
        }

        return 'ok';
    }

    private function handleCallback(Api $telegram, string|int $chatId, string $callbackData)
    {
        $lastData = SensorData::query()
            ->where('sensor_id', explode('_', $callbackData)[1])
            ->orderByDesc('created_at')
            ->first();
        $sensor = Sensor::find($lastData->sensor_id);

        $message = '*' . $sensor->name . '*' . PHP_EOL . PHP_EOL;
        $message .= 'Data: ' . ($lastData->value * 1000) . ' mm' . PHP_EOL;
        $message .= 'Status: *' . (is_null($lastData->status) ? '-' : strtoupper($lastData->status)) . '*' . PHP_EOL;
        $message .= 'Last Updated: ' . $lastData->created_at;

        $telegram->sendMessage([
            'chat_id' => $chatId,
            'text' => $message,
            'parse_mode' => 'Markdown'
        ]);
    }
}
