<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VisaDossier;
use Illuminate\Http\Request;

class VisaDossierController extends Controller
{
    // GET /api/visa-dossiers
    public function index()
    {
        return response()->json(
            VisaDossier::all()
        );
    }

    // GET /api/visa-dossiers/{id}
    public function show($id)
    {
        $dossier = VisaDossier::find($id);

        if (!$dossier) {
            return response()->json(['message' => 'Dossier not found'], 404);
        }

        return response()->json($dossier);
    }

    // POST /api/visa-dossiers
    public function store(Request $request)
    {
        $data = $request->validate([
            'applicant_name'   => 'required|string|max:255',
            'passport_number'  => 'required|string|max:50',
            'country'          => 'required|string|max:100',
            'status'           => 'required|in:pending,approved,rejected',
        ]);

        $dossier = VisaDossier::create($data);

        return response()->json([
            'message' => 'Visa dossier created',
            'data' => $dossier,
        ], 201);
    }

    // PUT /api/visa-dossiers/{id}
    public function update(Request $request, $id)
    {
        $dossier = VisaDossier::find($id);

        if (!$dossier) {
            return response()->json(['message' => 'Dossier not found'], 404);
        }

        $data = $request->validate([
            'applicant_name'   => 'sometimes|string|max:255',
            'passport_number'  => 'sometimes|string|max:50',
            'country'          => 'sometimes|string|max:100',
            'status'           => 'sometimes|in:pending,approved,rejected',
        ]);

        $dossier->update($data);

        return response()->json([
            'message' => 'Visa dossier updated',
            'data' => $dossier,
        ]);
    }

    // DELETE /api/visa-dossiers/{id}
    public function destroy($id)
    {
        $dossier = VisaDossier::find($id);

        if (!$dossier) {
            return response()->json(['message' => 'Dossier not found'], 404);
        }

        $dossier->delete();

        return response()->json([
            'message' => 'Visa dossier deleted',
        ]);
    }
}
