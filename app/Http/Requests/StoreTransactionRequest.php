<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'type' => ['required', 'in:income,expense'],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(function ($query) {
                    $query->where('user_id', auth()->id())
                        ->where('type', $this->input('type'));
                }),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'transaction_date' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'សូមបញ្ចូលចំណងជើង។',
            'amount.required' => 'សូមបញ្ចូលចំនួនទឹកប្រាក់។',
            'amount.min' => 'ចំនួនទឹកប្រាក់ត្រូវតែធំជាង 0។',
            'type.required' => 'សូមជ្រើសរើសប្រភេទ។',
            'category_id.required' => 'សូមជ្រើសរើសប្រភេទ។',
            'category_id.exists' => 'ប្រភេទដែលបានជ្រើសមិនត្រឹមត្រូវ ឬមិនត្រូវគ្នាជាមួយប្រភេទប្រតិបត្តិការ។',
            'transaction_date.required' => 'សូមបញ្ចូលកាលបរិច្ឆេទ។',
        ];
    }
}
