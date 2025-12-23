<?php

namespace App\Services;

use App\Models\Document;

class DocumentService
{
    public function get()
    {
        return Document::select('id', 'name', 'slug')
            ->where(['status' => 2])
            ->get();
    }

    public function getDocumentBySlug($slug)
    {
        return Document::select('id', 'name', 'content')
            ->where(['status' => 2, 'slug' => $slug])
            ->first();
    }
}