<?php

namespace App\Services;

use App\Models\Alphabet;
use App\Models\Medicine;
use App\Models\Substance;

class MedicineService
{
    public function getAlphabets($type = null)
    {
        $query = Alphabet::select('name', 'slug')->orderby('name')->where(['status' => 2]);
        if(!empty($type)) {
            $query->where('type', $type);
        }
        return $query->get();
    }

    public function getSubstance($request)
    {
        $query = Substance::select('id', 'name', 'headline', 'slug')
            ->orderby('name')
            ->where(['status' => 2]);

        if ($request->input('alphabet')) {
            $query->where('name', 'LIKE', $request->input('alphabet').'%');
        } else {
            $query->where('name', 'LIKE', '1%');
        }

        return $query->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();
    }

    public function getMedicines($request)
    {
        $query = Medicine::select('id', 'name', 'sub_title', 'slug')
            ->orderby('name')
            ->where(['status' => 2]);

        if ($request->input('alphabet')) {
            $query->where('name', 'LIKE', $request->input('alphabet').'%');
        } else {
            $query->where('name', 'LIKE', '1%');
        }

        return $query->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();
    }

    public function getSubstanceBySlug($slug)
    {
        return Substance::select()
            ->orderbyDesc('created_at')
            ->where(['status' => 2, 'slug' => $slug])
            ->first();
    }

    public function getMedicineBySlug($slug)
    {
        return Medicine::select()
            ->orderbyDesc('created_at')
            ->where(['status' => 2, 'slug' => $slug])
            ->first();
    }
}