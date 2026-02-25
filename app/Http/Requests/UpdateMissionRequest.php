<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
          return Auth::user() && Auth::user()->isClient();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
              'title' => 'required|max:30',
            'description' => 'required',
            'budget_min' => 'required|numeric',
            'budget_max' => 'nullable|numeric',
            'date_limit' => 'nullable|date',
            'status' => 'required'
       
        ];
    }
}
