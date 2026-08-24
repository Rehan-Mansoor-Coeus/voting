<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCharacterPointRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'character_id' => [
                'required',
                'exists:users,id',
                Rule::unique('character_points')->where(function ($query) {
                    return $query->where('candidate_id', request('candidate_id'));
                })->ignore($this->character_point),
            ],
            'candidate_id' => 'required|exists:employees,id',
            'punctuality' => 'required|numeric|min:0|max:20',
            'respect_instructions' => 'required|numeric|min:0|max:30',
            'teamwork' => 'required|numeric|min:0|max:20',
            'tidiness' => 'required|numeric|min:0|max:20',
            'initiative_leadership' => 'required|numeric|min:0|max:10',
        ];
    }

    public function messages()
    {
        return [
            'character_id.unique' => 'You have already given grading to this candidate.',
            'punctuality.max' => 'Punctuality cannot be more than 20 (20_Max).',
            'respect_instructions.max' => 'Respecting the instructions cannot be more than 30 (30_Max).',
            'teamwork.max' => 'Team work cannot be more than 20 (20_Max).',
            'tidiness.max' => 'Tidiness cannot be more than 20 (20_Max).',
            'initiative_leadership.max' => 'Initiative and leadership cannot be more than 10 (10_Max).',
            '*.numeric' => 'Scores may include decimals (for example 2.5 or 12.25).',
        ];
    }
}
