<?php

namespace App\Http\Controllers\Api;

use App\Models\Patient;
use Illuminate\Http\Request;
use  App\Http\Controllers\Controller;

class PatientController extends Controller
{
    public function index()
    {   
        echo "hhh";
        // return response()->json(Patient::all(), 200);
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'email|unique:patients,email',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female',
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string',
            'medical_condition' => 'required|string',
            'password' => 'required|string|min:8'
        ]);

        $Patient = Patient::create($request->all());
        return response()->json($Patient, 201);
    }

   
    public function show($id)
    {
        $Patient = Patient::find($id);

        if (!$Patient) {
            return response()->json(['message' => 'Patient non trouvé'], 404);
        }

        return response()->json($Patient, 200);
    }

    
    public function update(Request $request, $id)
    {
        $Patient = Patient::find($id);

        if (!$Patient) {
            return response()->json(['message' => 'Patient non trouvé'], 404);
        }

        $Patient->update($request->all());
        return response()->json($Patient, 200);
    }

   
    public function destroy($id)
    {
        $Patient = Patient::find($id);

        if (!$Patient) {
            return response()->json(['message' => 'Patient non trouvé'], 404);
        }

        $Patient->delete();
        return response()->json(['message' => 'Patient supprimé'], 200);
    }
}
