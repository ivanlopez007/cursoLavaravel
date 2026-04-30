<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http as FacadesHttp;
use League\Uri\Http;
use Nette\Utils\Json;

class QueriesController extends Controller
{
    /**
     * Obtiene todos los registros de productos.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function get()
    {
        $products = Product::all();
        return response()->json($products);
    }

    /**
     * Busca un producto por su ID.
     *
     * @param int $id  ID del producto
     * @return \Illuminate\Http\JsonResponse
     */
    public function getId(int $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Id no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json($product);
    }

    /**
     * Obtiene únicamente los campos name y description,
     * ordenados de manera descendente.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getNames()
    {
        $products = Product::select('name', 'description')
            ->orderBy('name', 'desc')
            ->get();

        return response()->json($products);
    }

    /**
     * Busca productos por nombre exacto y precio mayor al valor dado.
     *
     * @param string $name   Nombre del producto
     * @param float|int $price  Precio mínimo
     * @return \Illuminate\Http\JsonResponse
     */
    public function getByNames(string $name, $price)
    {
        $products = Product::where('name', $name)
            ->where('price', '>', $price)
            ->orderBy('name', 'asc')
            ->select('name', 'description')
            ->get();

        return response()->json($products);
    }

    /**
     * Busca coincidencias parciales en la descripción usando LIKE.
     *
     * @param string $value Texto a buscar
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchString(string $value)
    {
        $products = Product::where('description', 'like', "%{$value}%")->get();

        return response()->json($products);
    }

    /**
     * Ejemplo de búsqueda usando OR con Eloquent.
     *
     * @param string $value Texto a buscar
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchOr(string $value)
    {
        $products = Product::where('name', 'like', "%{$value}%")
            ->orWhere('name', 'like', "%{$value}%")
            ->get();

        return response()->json($products);
    }

    /**
     * Realiza una búsqueda avanzada según parámetros opcionales.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function advanceSearch(Request $request)
    {
        $products = Product::where(function ($query) use ($request) {
            if ($request->input('name')) {
                $query->where('name', 'like', "%{$request->input('name')}%");
            }
        })
            ->where(function ($query) use ($request) {
                if ($request->input('description')) {
                    $query->where('description', 'like', "%{$request->input('description')}%");
                }
            })
            ->where(function ($query) use ($request) {
                if ($request->input('price')) {
                    $query->where('price', 'like', "%{$request->input('price')}%");
                }
            })
            ->get();

        return response()->json($products);
    }

    /**
     * Ejemplo de JOIN entre productos y categoría.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchJoin()
    {
        $products = Product::join('category', 'product.category_id', '=', 'category.id')
            ->select('product.*', 'category.name as category')
            ->get();

        return response()->json($products);
    }

    /**
     * Agrupa productos por categoría y obtiene conteo por cada una.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function groupBy()
    {
        $result = Product::join('category', 'product.category_id', '=', 'category.id')
            ->select('category.id', 'category.name', DB::raw('COUNT(product.id) as total'))
            ->groupBy('category.id', 'category.name')
            ->get();

        return response()->json($result);
    }

}
