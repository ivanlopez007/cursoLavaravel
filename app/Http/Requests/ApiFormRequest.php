<?php

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ApiFormRequest extends FormRequest
{

    protected function
    failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            "mesagge" => "Error",
            "error" => $validator->errors()
        ]));
    }
}
