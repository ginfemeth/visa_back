<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VisaDossierController extends Controller
{
    private array $dossiers = [
        [
            'id' => 1,
            'applicant_name' => 'John Doe',
            'passport_number' => 'X123456',
            'country' => 'Canada',
            'status' => 'pending',
        ],
        [
            'id' => 2,
            'applicant_name' => 'Jane Smith',
            'passport_number' => 'Y987654',
            'country' => 'France',
            'status' => 'approved',
        ],
    ];

    public function index()
    {
        return response()->json($this->dossiers);
    }

    public function show($id)
    {
        $dossier = collect($this->dossiers)->firstWhere('id', (int) $id);

        if (!$dossier) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json($dossier);
    }

    public function store(Request $request)
    {
        return response()->json([
            'message' => 'Visa dossier created',
            'data' => $request->all(),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        return response()->json([
            'message' => "Visa dossier {$id} updated",
            'data' => $request->all(),
        ]);
    }

    public function destroy($id)
    {
        return response()->json([
            'message' => "Visa dossier {$id} deleted",
        ]);
    }
}

