<?php

namespace App\Http\Controllers;

use App\Models\ServiceFrequency;
use Illuminate\Http\Request;

class ServiceFrequencyController extends Controller
{
    public function store(Request $request)
    {
        $existing = ServiceFrequency::first();

        if ($existing) {
            $existing->update([
                'data' => $request->all(),
            ]);
            return response()->json($existing->data);
        }

        $new = ServiceFrequency::create([
            'data' => $request->all(),
        ]);

        return response()->json($new->data);
    }

    public function show()
    {
        $first = ServiceFrequency::latest()->first();

        return response()->json($first?->data ?? []);
    }
}

