<?php

namespace App\Http\Requests;
use Illuminate\Validation\Rule;
use App\Models\Project;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
{
    // Check if the user making the request is an industry partner
    // You may need to adjust the logic depending on your User and IndustryPartner models
    return $this->user()->usertype === 'Industry Partner';
}
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required | min:5',
            'description' => 'required|min:3',
            'team_size' => 'required|integer|between:3,6',
            'trimester' => 'required|integer|between:1,3',
            'year' => 'required|integer|between:2020,2030',
        ];
    }

}
