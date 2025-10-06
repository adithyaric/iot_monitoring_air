<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function getUsers() {
        $users = User::all();
        return response()->json($users);
    }

    public function welcome(Request $request): \Inertia\Response
    {
        $search = $request->search ?? '';
    
        // Query semua sensor tanpa terikat dengan user
        $sensors = Sensor::where('name', 'LIKE', '%'.$search.'%')->orderBy('name')->get();
    
        return Inertia::render('Welcome', [
            'sensors' => $sensors,
            'data' => $this->getSensorDatas($search),
        ]);
    }

    public function dashboard(Request $request): \Inertia\Response
    {
        $user = Auth::user();
        $search = $request->search ?? '';

        if ($user->role == 'admin') {
            $sensors = Sensor::where('name', 'LIKE', '%'.$search.'%')->orderBy('name')->get();
        } else {
            $sensors = Sensor::orderBy('name')->get();
        }
        return Inertia::render('Dashboard', [
            'role' => $user->role,
            'sensors' => $sensors,
            'unassign' => $this->getUnassign($user),
            'data' => $this->getSensorData($user, $search),
            'users' => User::where('role', 'user')->get()
        ]);
    }

    private function getUnassign($user)
    {
        $assigns = $user->sensorAssigns()->getResults()->map(function ($d) {
            return $d->sensor_id;
        });
        return Sensor::whereNotIn('id', $assigns->toArray())->orderBy('name')->get();
    }

    private function getSensorData($user, $search)
    {
        $assigns = $user->sensorAssigns()->select('sensor_id')->getResults();
        $result = new Collection();
        foreach ($assigns as $assign) {
            $find = Sensor::where('id', $assign->sensor_id)->where('name', 'LIKE', '%'.$search.'%')->get();

            if (count($find) > 0) {
                $sensor = $find->first();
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
                $sensor->data = [
                    'label' => $labels,
                    'data' => $data
                ];
                unset($sensor->sensorData);
                $result->add($sensor);
            }
        }

        $result = $result->sortBy('name')->values();

        return $result;
    }
    
    private function getSensorDatas($search)
{
    $sensors = Sensor::where('name', 'LIKE', '%'.$search.'%')->get();
    $result = new Collection();

    foreach ($sensors as $sensor) {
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

        $sensor->data = [
            'label' => $labels,
            'data' => $data
        ];
        unset($sensor->sensorData); // Hindari membawa data yang tidak dibutuhkan
        $result->add($sensor);
    }

    return $result->sortBy('name')->values();
}

}
