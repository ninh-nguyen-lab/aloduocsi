<?php

namespace App\Services;

use App\Models\Store;

class StoreService
{
    public function get()
    {
        return Store::select('id', 'address', 'slug')
            ->orderbyDesc('created_at')
            ->where(['status' => 2])
            ->get();
    }

    public function getStoreBySlug($slug)
    {
        return Store::select('id', 'image', 'name', 'address', 'operating_time', 'phone', 'slug', 'map')
            ->orderbyDesc('created_at')
            ->where(['status' => 2, 'slug' => $slug])
            ->first();
    }
}