<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BackendController extends Controller
{

    private $names = [
        1 => ['name' => 'Ana',    'age' => 30],
        2 => ['name' => 'Héctor', 'age' => 25],
        3 => ['name' => 'Juan',   'age' => 20],
    ];

    public function getAll()
    {
        return response()->json($this->names);
    }

    //Defino un valor por si es que no se envio ningun parametro
    public function get(int $id = 0)
    {
        if (isset($this->names[$id])) {
            return response()->json($this->names[$id]);
        }

        return response()->json(['error' => 'Persona no existente'], Response::HTTP_NOT_FOUND);
    }

    public function create(Request $request)
    {
        $person = [
            "id" => count($this->names) + 1,
            "name" => $request->input('name'),
            "age" => $request->input('age'),
        ];

        // $this->names[$person['id']] = $person;
        $this->names[$person['id']] = $person;

        return response()->json(['message' => 'Persona creada', "Persona" => $person], Response::HTTP_CREATED);
    }

    public function update(Request $request, $id)
    {

        //en el input se puede enviar el valor y el valor por defecto.
        if (isset($this->names[$id])) {
            $this->names[$id]["name"] = $request->input("name", $this->names[$id]["name"]);
            $this->names[$id]["age"] = $request->input("age");

            return response()->json([
                'Message' => 'Persona actualizada',
                'persona' => $this->names[$id]
            ]);
        }

        return response()->json(['error' => 'Persona no existente'], Response::HTTP_NOT_FOUND);
    }

    public function delete(int $id)
    {

        //en el input se puede enviar el valor y el valor por defecto.
        if (isset($this->names[$id])) {
            unset($this->names[$id]);

            return response()->json(['message' => 'Se elimino correctamente']);
        }

        return response()->json(['error' => 'Persona no existente'], Response::HTTP_NOT_FOUND);
    }
}
