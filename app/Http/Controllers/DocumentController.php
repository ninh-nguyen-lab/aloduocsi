<?php

namespace App\Http\Controllers;

use App\Services\DocumentService;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    protected $documentService;

    public function __construct()
    {
        $this->documentService = new DocumentService();
    }

    public function index(Request $request, $slug)
    {
        $document = $this->documentService->getDocumentBySlug($slug);

        return view('pages.document', [
            'document'     => $document,
            'slug'          => $slug
        ]);
    }
}
