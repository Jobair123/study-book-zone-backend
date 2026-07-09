<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ebook;

class EbookController extends Controller
{
    public function index()
    {
        return response()->json(
            Ebook::latest()->get()
        );
    }

    public function show(string $slug)
    {
        return response()->json(
            Ebook::where('slug', $slug)->firstOrFail()
        );
    }
}