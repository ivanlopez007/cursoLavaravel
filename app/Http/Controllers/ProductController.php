<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{

    //metodo para obtener todos los productos con paginación
    public function index(Request $request)
    {

        //paginando el resultado de la consulta, por defecto se muestran 10 productos por página
        $perPage = $request->query('per_page', 10);

        $page = $request->query('page', 0);

        $offset = $page * $perPage;

        $products = Product::skip($offset)->take($perPage)->get();

        return response()->json($products);
    }

    // método para crear un nuevo producto
    public function store(Request $request)
    {

        //este es un ejemplo en el mejor de los casos.

        try {
            //el método validate se encarga de validar los datos recibidos en la petición, si los datos no cumplen con las reglas de validación, se lanza una excepción ValidationException
            //Los mensajes personalizados llevan el atributo y required asignandole un mesaje 
            $validateData = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'price' => 'required|numeric',
                'category_id' => 'required|exists:category,id',
            ], [
                'name.required' => 'El nombre del producto es obligatorio',
                'description.required' => 'La descripcion del producto es necesario!!!',
                'price.required' => 'El precio del producto es obligatorio',
                'category_id.required' => 'La categoria no existe',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
        //la funcion create se encarga de crear un nuevo producto en la base de datos con los datos validados, y devuelve el producto creado en formato JSON
        $products = Product::create($validateData);

        //regresar la respuesta en formato JSON con el producto creado
        return response()->json($products);
    }




    public function update(UpdateProductRequest $request, Product $product)
    {

        try {
            $validateData = $request->validated();
            $product->update($validateData);
            return response()->json(["message" => "Producto actualizado exitosamente", "product" => $product], 200);
        } catch (Exception $e) {
            return response()->json(["message" => $e], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
