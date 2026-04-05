<?php

namespace App\Http\Requests;
use Illuminate\Validation\Rule;
use App\Models\Project;
use App\Models\IndustryPartner;

use Illuminate\Foundation\Http\FormRequest;

class CreateProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
{
    // Check if the user making the request is an industry partner
    // You may need to adjust the logic depending on your User and IndustryPartner models
    $user = $this->user();
    return $user->usertype === 'Industry Partner'&& $user->industryPartner->approved;
}
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'min:5',
                Rule::unique('projects')->where(function ($query) {
                    return $query->where('trimester', $this->trimester)
                        ->where('year', $this->year);
                }),
            ],
            'description' => 'required|min:3',
            'team_size' => 'required|integer|between:3,6',
            'trimester' => 'required|integer|between:1,3',
            'year' => 'required|integer|between:2020,2030',
        ];
    }

    public function messages(): array
    {
        return [
            'title.unique' => 'A project with the same name already exists in the selected trimester and year.',
        ];
    }
}
