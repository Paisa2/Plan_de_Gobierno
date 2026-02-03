<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PersonaController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ci' => 'required|string|max:20|unique:personas,ci',
            'nombre_completo' => 'required|string|max:255',
            'celular' => 'required|string|max:15',
            'ocupacion' => 'required|string|max:50',
            'fecha_nacimiento' => 'required|date',
            'personas_en_casa' => 'required|integer|min:1',
            'distrito' => 'required|string|max:5',
            'otb' => 'required|string|max:255',
            'recinto' => 'required|string|max:255',
            'referencia' => 'required|string',
            'latitud' => 'required|numeric',
            'longitud' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $anioNacimiento = Carbon::parse($request->fecha_nacimiento)->year;
        $anioActual = now()->year;
        $edad = $anioActual - $anioNacimiento;

        if ($edad < 18) {
            return response()->json([
                'errors' => [
                    'fecha_nacimiento' => ['La persona es menor de edad, tiene que ser mayor de edad para poder registrarse']
                ]
            ], 422);
        }

        Persona::create([
            'ci' => $request->ci,
            'nombre_completo' => $request->nombre_completo,
            'celular' => $request->celular,
            'ocupacion' => $request->ocupacion,
            'edad' => $edad,
            'distrito' => $request->distrito,
            'otb' => $request->otb,
            'recinto' => $request->recinto,
            'latitud' => $request->latitud,
            'longitud' => $request->longitud,
            'referencia' => $request->referencia,
            'personas_en_casa' => $request->personas_en_casa,
        ]);

        return response()->json([
            'message' => 'Registro guardado correctamente'
        ], 200);
    }
}
