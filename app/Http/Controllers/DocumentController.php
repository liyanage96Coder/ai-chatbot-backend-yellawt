<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;


class DocumentController extends Controller
{
 public function upload(Request $request)
{
    $request->validate([
        'client_id' => 'required|exists:clients,id',
    ]);


    // Create Document record (optional)
    $doc = Document::create([
        'client_id' => $request->client_id,
        'organization_details' => $request->organization_details,
    ]);

    return response()->json(['message' => 'Organization Details add successfully']);
}

}
