<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'product_id'   => 'required|exists:products,id',
            'category_id'  => 'required|exists:categories,id',
            'name'         => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'description'  => 'nullable|string',
            'long_description' => 'nullable|string',
            'status'       => 'required|in:active,inactive',
            'images'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'sizes'  => 'nullable|array',
            'sizes.*' => 'exists:sizes,id',
            'colors'  => 'nullable|array',
            'colors.*' => 'exists:colors,id',
        ];
    }

    public function messages()
    {
        return [
            'product_id.required' => 'Product is required',
            'product_id.exists'   => 'Product not found',
            'category_id.required' => 'Category is required',
            'category_id.exists'   => 'Category not found',
            'name.required'        => 'Name is required',
            'name.string'          => 'Name must be a string',
            'name.max'             => 'Name must be less than 255 characters',
            'price.required'       => 'Price is required',
            'price.numeric'        => 'Price must be a number',
            'price.min'            => 'Price must be greater than 0',
            'description.string'   => 'Description must be a string',
            'long_description.string' => 'Long description must be a string',
            'status.required'      => 'Status is required',
            'status.in'            => 'Status must be active or inactive',
            'images.image'         => 'Images must be an image',
            'images.mimes'         => 'Images must be in jpg, jpeg, or png format',
            'images.max'           => 'Images must be less than 2MB',
            'sizes.array' => 'Sizes must be an array',
            'sizes.*.exists' => 'Selected size is invalid',
            'colors.array' => 'Colors must be an array',
            'colors.*.exists' => 'Selected color is invalid',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        session()->flash('form_error', 'update');
        throw new HttpResponseException(
            redirect()->back()
                ->withErrors($validator)
                ->withInput()
        );
    }
}
