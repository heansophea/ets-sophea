<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('category')->id;

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories')->where(function ($query) {
                    return $query->where('user_id', auth()->id())
                        ->where('type', $this->input('type'));
                })->ignore($categoryId),
            ],
            'type' => ['required', 'in:income,expense'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'សូមបញ្ចូលឈ្មោះប្រភេទ។',
            'name.unique' => 'ឈ្មោះប្រភេទនេះមានរួចហើយសម្រាប់ប្រភេទនេះ។',
            'type.required' => 'សូមជ្រើសរើសប្រភេទ។',
            'type.in' => 'ប្រភេទត្រូវតែជា income ឬ expense។',
        ];
    }
}
