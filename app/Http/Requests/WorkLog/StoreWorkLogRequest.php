<?php

namespace App\Http\Requests\WorkLog;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreWorkLogRequest extends FormRequest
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
            'started_at' => ['required', 'date'],
            'finished_at' => ['required', 'date', 'after:started_at'],
            'is_office' => ['required', 'boolean'],
            'employee_name' => ['required', 'string'],
            'project_name' => ['required', 'string'],
            'task_name' => ['required', 'string'],
            'comment' => ['nullable', 'string'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $start = $this->input('started_at');
            $end = $this->input('finished_at');
            if ($start && $end) {
                $diff = (strtotime($end) - strtotime($start)) / 3600;
                if ($diff > 8) {
                    $validator->errors()->add('finished_at', 'разница не модет быть больше 8 часов');
                }
            }
        });
    }
}
