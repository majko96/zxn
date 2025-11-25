<?php

namespace app\Http\Requests\Api;

use App\Data\PingData;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PingRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'uuid' => ['required', 'string'],
            'battery_percent' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function toDto(): PingData
    {
        return PingData::fromArray($this->validated());
    }
}
