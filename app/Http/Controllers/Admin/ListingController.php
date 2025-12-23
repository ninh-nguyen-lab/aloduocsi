<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ListingController extends Controller
{
    public function index(Request $request, $modelName) {
        $user = Auth::guard('admin')->user();
        $model = 'App\Models\\'.ucfirst($modelName);
        $model = new $model;
        $configs = $model->listingConfigs();
        $filterResult = $model->getFilter($request, $configs, $modelName);
        $orderBy = [
            'field' => 'id',
            'sort'  => 'desc'
        ];
        if($request->input('sort')) {
            $field = substr($request->input('sort'), 0, strrpos($request->input('sort'), "_"));
            $sort = substr($request->input('sort'), strrpos($request->input('sort'), "_") + 1);
            $orderBy = [
                'field' => $field,
                'sort'  => $sort
            ];
        }
        $recursive = isset($model->recursive) ? $model->recursive : false;
        $records = $model->getRecords($filterResult['conditions'], 10, $orderBy, $recursive);

        return view('admin.listing', [
            'user'          => $user, 
            'modelName'     => $modelName,
            'title'         => $model->title,
            'filter'        => isset($model->filter) ? $model->filter : true,
            'created'       => isset($model->created) ? $model->created : true,
            'recursive'     => $recursive,
            'records'       => $records,
            'configs'       => $filterResult['configs'],
            'orderBy'       => $orderBy
        ]);
    }
}
