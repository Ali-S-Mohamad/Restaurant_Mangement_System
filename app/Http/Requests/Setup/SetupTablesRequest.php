<?php
namespace App\Http\Requests\Setup;

use Illuminate\Foundation\Http\FormRequest;

class SetupTablesRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'branch_name' => ['required', 'string', 'max:255'],
            'tables'      => ['required', 'array', 'min:1'],     // Must have at least 1 table
            'tables.*'    => ['required', 'string', 'distinct'], // e.g. "Table 1", "VIP"
        ];
    }
}
