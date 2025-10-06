<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use App\Models\SensorAssign;
use App\Models\SensorData;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use App\Models\TelegramUser;
use Telegram\Bot\Api;

class SensorController extends Controller
{
    private Api $telegram;

    public function __construct(Api $telegram)
    {
        $this->telegram = $telegram;
    }

    public function add(Request $request): Response
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'required|string'
        ]);
        $apiKey = $this->getApiKey();
        try {
            Sensor::create([
                'name' => $request->name,
                'api_key' => $apiKey,
                'description' => $request->description
            ]);
        } catch (\Exception $ex) {
            $message = $ex->getMessage();
            if (str_contains($ex->getMessage(), 'Duplicate entry')) {
                $message = "Sensor with name $request->name already exist!";
            }

            return redirect()->back()->withErrors([
                'message' => $message
            ]);
        }

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    public function update(Request $request, $id): Response
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'required|string'
        ]);

        $sensor = Sensor::find($id);
        if (is_null($sensor))
        {
            return redirect()->back()->withErrors([
                'message' => 'Sensor data not found!'
            ]);
        }

        $sensor->name = $request->name;
        $sensor->description = $request->description;
        try {
            $sensor->save();
        } catch (\Exception $ex) {
            $message = $ex->getMessage();
            if (str_contains($ex->getMessage(), 'Duplicate entry')) {
                $message = "Sensor with name $request->name already exist!";
            }

            return redirect()->back()->withErrors([
                'message' => $message
            ]);
        }

        return redirect()->intended(RouteServiceProvider::HOME, 303);
    }

    public function delete($id): Response
    {
        $sensor = Sensor::find($id);
        if (is_null($sensor))
        {
            return redirect()->back()->withErrors([
                'message' => 'Sensor data not found!'
            ]);
        }

        $sensor->delete();
        SensorAssign::where('sensor_id', $id)->delete();
        SensorData::where('sensor_id', $id)->delete();

        return redirect()->intended(RouteServiceProvider::HOME, 303);
    }

    public function assign(Request $request): Response
    {
        $user = User::find($request->user);
        foreach ($request->assign as $sensorId) {
            $check = SensorAssign::where([
                'user_id' => $user->id,
                'sensor_id' => $sensorId
            ])->get();

            if (count($check) == 0) {
                SensorAssign::create([
                    'user_id' => $user->id,
                    'sensor_id' => $sensorId
                ]);
            }
        }

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    public function unassign($id): Response
    {
        $user = Auth::user();
        $sensorAssign = SensorAssign::where([
            'user_id' => $user->id,
            'sensor_id' => $id
        ])->get()->first();

        $sensorAssign->delete();

        return redirect()->intended(RouteServiceProvider::HOME, 303);
    }

    public function uploadData(Request $request): Response
    {
        $apiKey = $request->query('api_key');
        $value = $request->query('value');
        $status = $request->query('status');

        $sensor = Sensor::where('api_key', $apiKey)->get();
        if (count($sensor) == 0) {
            return response()->json([
                'message' => 'Data not found'
            ], Response::HTTP_NOT_FOUND);
        } else {
            $sensor->first()->sensorData()->save(new SensorData([
                'value' => $value,
                'status' => trim($status)
            ]));
            
            if (strtolower(trim($status)) != 'normal') {
                $recipients = TelegramUser::query()->where('status', TelegramUser::STATUS_JOIN)->get();

                $message = '⚠️⚠️⚠️ *ALERT*!!! ⚠️⚠️⚠️' . PHP_EOL;
                $message .= $sensor->first()->name . PHP_EOL . PHP_EOL;
                $message .= 'Data: ' . ($value * 1000) . ' mm' . PHP_EOL;
                $message .= 'Status: ' . (is_null($status) ? '-' : strtoupper($status));

                foreach ($recipients as $recipient) {
                    $this->telegram->sendMessage([
                        'chat_id' => $recipient->chat_id,
                        'text' => $message,
                        'parse_mode' => 'Markdown'
                    ]);
                }
            }

            return response()->json([], Response::HTTP_CREATED);
        }
    }

    public function generateReport(Request $request, ReportService $service): Response
    {
        $start = $request->start;
        $end = $request->end;
        $user = Auth::user();
        return $service->generate($user, $start == 'NaN' ? null : $start, $end == 'NaN' ? null : $end);
    }

    public function getSensorData($id): Response
    {
        $sensor = Sensor::find($id);
        if ($sensor == null) {
            return response()->json([
                'message' => 'Sensor not found'
            ], Response::HTTP_NOT_FOUND);
        }

        $labels = array();
        $data = array();
        $sensorData = $sensor->sensorData()->selectRaw("
                        *,
                        CONCAT_WS(
                            ' ',
                            CONCAT_WS('/', YEAR(created_at), MONTH(created_at), DAY(created_at)),
                            CONCAT_WS(':', HOUR(created_at), MINUTE(created_at))
                        ) as without_second
                    ")
            ->groupByRaw('without_second')
            ->orderBy('created_at', 'DESC')
            ->limit(50)
            ->get();

        foreach ($sensorData->sortBy('created_at') as $d) {
            $labels[] = $d->created_at->format('d/m/Y H:i:s');
            $data[] = $d->value * 1000;
        }

        return response()->json([
            'data' => $data,
            'label' => $labels
        ]);
    }

    public function getLastData($id): Response
    {
        $sensor = Sensor::find($id);
        if ($sensor == null) {
            return response()->json([
                'message' => 'Sensor not found'
            ], Response::HTTP_NOT_FOUND);
        }

        $label = "";
        $data = "No Data";

        $sensorData = $sensor->sensorData()->orderBy('created_at', 'DESC')->limit(1)->get();
        if ($sensorData != null && count($sensorData) > 0) {
            $label = $sensorData[0]->created_at->format('d/m/Y H:i:s');
            $data = $sensorData[0]->value * 1000;
        }

        return response()->json([
            'data' => $data,
            'label' => $label
        ]);
    }

    public function getUnassignSensor($id, Request $request): Response
    {
        $result = [];
        $user = User::find($id);
        if ($user != null) {
            $assigns = $user->sensorAssigns()->getResults()->map(function ($d) {
                return $d->sensor_id;
            });
            $result = Sensor::whereNotIn('id', $assigns->toArray())->orderBy('name')->get();
        } else {
            $result = Sensor::all();
        }

        return response()->json([
            'data' => $result
        ]);
    }

    private function getApiKey(): string
    {
        $temp = Str::random(8);

        while(Sensor::withTrashed()->where(['api_key' => $temp])->count() > 0)
        {
            $temp = Str::random(8);
        }

        return $temp;
    }
}
