<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DetailController extends Controller
{
    public function index($modelName, $id) {
        $user = Auth::guard('admin')->user();
        $model = 'App\Models\\'.ucfirst($modelName);
        $model = new $model;
        $configs = $model->detailConfigs();
        $record = $model::where(['id' => $id])->firstOrFail();
        $dropdown_list = [];
        foreach($configs as $config) {
            if(!empty($config['dropdown_list'])) {
                $model_dropdown = 'App\Models\\'.$config['dropdown_list']['model'];
                $dropdown_list = array_merge($dropdown_list, [$config['dropdown_list']['name'] => $model_dropdown::orderbyDesc('id')->get()]);
            }
        }

        $settingView = array_merge([
            'user'          => $user,
            'modelName'     => strtolower($modelName),
            'title'         => (!empty($record->headline)) ? $record->headline : $record->name,
            'configs'       => $configs,
            'record'        => $record,
        ], $dropdown_list);
        
        return view('admin.detail', $settingView);
    }
}
