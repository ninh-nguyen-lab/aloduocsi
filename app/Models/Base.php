<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cookie;

class Base extends Model
{
    use HasFactory;

    public function listingConfigs() {
        return $this->getConfigs('listing');
    }

    public function detailConfigs() {
        return $this->getConfigs('detail');
    }

    public function editingConfigs() {
        return $this->getConfigs('editing');
    }

    public function getConfigs($interface) {
        $configs = $this->configs();
        $result = [];
        foreach($configs as $config) {
            if(!empty($config[$interface]) && $config[$interface] == true) {
                $result[] = $config;
            }
        }
        return $result;
    }

    public function getRecords($conditions, $pages = 10, $orderBy, $recursive) {
        if($recursive) {
            return self::orderBy($orderBy['field'], $orderBy['sort'])->where($conditions)->paginate(1000)->withQueryString();
        }
        return self::orderBy($orderBy['field'], $orderBy['sort'])->where($conditions)->paginate($pages)->withQueryString();
    }

    public function getFilter($request, $configs, $modelName) {
        $conditions = [];
        if($request->method() == "POST") {
            foreach($configs as &$config) {
                if(!empty($config['filter'])) {
                    $value = $request->input($config['field']);
                    switch ($config['filter']) {
                        case 'equal':
                            if(!empty($value)) {
                                $conditions[] = [
                                    'field' => $config['field'],
                                    'where' => '=',
                                    'value' => $value
                                ];
                                $config['filter_value'] = $value;
                            }
                            break;
                        case 'like':
                            if(!empty($value)) {
                                $conditions[] = [
                                    'field' => $config['field'],
                                    'where' => 'like',
                                    'value' => '%'.$value.'%'
                                ];
                                $config['filter_value'] = $value;
                            }
                            break;
                        case 'between':
                            if(!empty($value['from'])) {
                                $conditions[] = [
                                    'field' => $config['field'],
                                    'where' => '>=',
                                    'value' => $value['from']
                                ];
                                $config['filter_from_value'] = $value['from'];
                            }
                            if(!empty($value['to'])) {
                                $conditions[] = [
                                    'field' => $config['field'],
                                    'where' => '<=',
                                    'value' => $value['to']
                                ];
                                $config['filter_to_value'] = $value['to'];
                            }
                            break;
                    }
                }
            }
            Cookie::queue(strtolower($modelName).'_filter', json_encode($conditions), 24 * 60); // Cookie: 24 hours
        } else { // Method: GET
            $conditions = json_decode(Cookie::get(strtolower($modelName).'_filter'));
            if(!empty($conditions)) {
                foreach($conditions as &$condition) {
                    $condition = (array)$condition;
                    foreach($configs as &$config) {
                        if($config['field'] == $condition['field']) {
                            switch ($config['filter']) {
                                case 'equal':
                                    $config['filter_value'] = $condition['value'];
                                    break;
                                case 'like':
                                    $config['filter_value'] = str_replace("%", "", $condition['value']);
                                    break;
                                case 'between':
                                    if($condition['where'] == ">=") {
                                        $config['filter_from_value'] = $condition['value'];
                                    } else {
                                        $config['filter_to_value'] = $condition['value'];
                                    }
                                    break;
                            }
                        }
                    }
                }
            }
        }
        return array(
            'conditions'    => $conditions,
            'configs'       => $configs
        );
    }

    public function defaultListConfigs($detail = false, $edit = true, $delete = true) {
        return array(
            array(
                'field' => 'detail',
                'name'  => 'Chi tiết',
                'type'  => 'detail',
                'listing'   => $detail,
                'editing'   => false
            ),
            array(
                'field' => 'edit',
                'name'  => 'Sửa',
                'type'  => 'edit',
                'listing'   => $edit,
                'editing'   => false
            ),
            array(
                'field' => 'delete',
                'name'  => 'Xóa',
                'type'  => 'delete',
                'listing'   => $delete,
                'editing'   => false
            )
        );
    }
}
