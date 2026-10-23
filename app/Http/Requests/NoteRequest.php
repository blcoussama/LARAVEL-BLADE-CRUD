<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NoteRequest extends FormRequest
{
    /** Longueur maximale d'une note (en caractères). */
    public const MAX_LENGTH = 10000;

    /**
     * L'autorisation sur la note elle-même est vérifiée par NotePolicy dans le contrôleur.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'note' => ['required', 'string', 'max:'.self::MAX_LENGTH],
        ];
    }
}
