<?php
namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SendApiRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            "url"      => ['required', 'url'],
            "method"   => ['required', 'string', 'in:GET,POST,PUT,DELETE,PATCH'],
            "headers"  => ['nullable', 'array'],
            "body"     => ['nullable', 'array'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('method') && is_string($this->method)) {
            $this->merge([
                'method' => strtoupper(trim($this->method)),
            ]);
        }
    }
}
