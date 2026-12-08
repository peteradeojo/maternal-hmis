<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function getEntityActivity(Request $request)
    {
        $data = $request->validate([
            'model' => 'required|string',
            'id' => 'required|integer',
        ]);
    }
}
