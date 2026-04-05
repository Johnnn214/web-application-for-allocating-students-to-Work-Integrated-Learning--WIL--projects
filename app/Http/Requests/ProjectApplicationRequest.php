<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\ProjectApplication;

class ProjectApplicationRequest extends FormRequest
{
    public function rules()
    {
        return [
            'justification' => 'required|string|max:255',
        ];
    }
}