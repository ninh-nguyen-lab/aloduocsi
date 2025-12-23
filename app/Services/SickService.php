<?php

namespace App\Services;

use App\Models\Sick;

class SickService
{
    public function get()
    {
        return Sick::select('id', 'name', 'slug')
            ->orderbyDesc('created_at')
            ->where(['status' => 2])
            ->get();
    }

    public function getSickBySeasonal()
    {
        return Sick::select('id', 'image', 'name', 'slug')
            ->orderbyDesc('created_at')
            ->where(['status' => 2, 'seasonal_illness' => 2])
            ->get();
    }

    public function getSickBySlug($slug)
    {
        return Sick::select('id', 'image', 'name', 'headline', 'description', 'content', 'symptom', 'causes', 'risks', 'cure', 'living_mode', 'reference', 'slug', 'created_at', 'tags')
            ->orderbyDesc('created_at')
            ->where(['status' => 2, 'slug' => $slug])
            ->first();
    }
}