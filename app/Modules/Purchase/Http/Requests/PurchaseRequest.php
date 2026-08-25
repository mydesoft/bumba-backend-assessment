<?php

namespace App\Modules\Purchase\Http\Requests;

use App\Traits\AuthenticationTrait;
use Illuminate\Foundation\Http\FormRequest;

class PurchaseRequest extends FormRequest
{
    use AuthenticationTrait;
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->canPerform($this->user_id);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'string', 'exists:users,id'],
            'product' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'gt:0'],
        ];
    }
}
