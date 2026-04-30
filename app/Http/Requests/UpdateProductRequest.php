<?php

namespace App\Http\Requests;

use ApiFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;



class UpdateProductRequest extends ApiFormRequest


{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    // Verifica los campos que estoy mandando, y ajustando algunas reglas ** Por ejemplo required, string, max: 255
    public function rules(): array
    {

        return [
            'name' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:category,id',
        ];
    }

    // calida los campos requerido, regresando el mensaje de error personalizado
    public function
    messages(): array
    {
        return [
            'name.required' => 'El nombre del producto es obligatorio',
            'description.required' => 'La descripcion del producto es necesario!!!',
            'price.required' => 'El precio del producto es obligatorio',
            'category_id.required' => 'La categoria no existe',
        ];
    }
}
