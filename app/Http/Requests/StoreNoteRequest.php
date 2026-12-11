<?php

namespace App\Http\Requests;

use App\Models\Note;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Ownership is enforced by NotePolicy via ->can() on the routes.
        return true;
    }

    public function rules(): array
    {
        return [
            'description' => ['required', 'string', 'min:3', 'max:1000'],
            'state' => ['sometimes', Rule::in(Note::STATES)],
        ];
    }

    public function messages(): array
    {
        return [
            'description.required' => 'Please write something in your note.',
            'description.min' => 'The note must be at least :min characters long.',
            'description.max' => 'The note may not be longer than :max characters.',
            'state.in' => 'Please choose a valid state.',
        ];
    }
}
