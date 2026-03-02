<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class responsable de la validation
 */

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Autorise tous les utilisateurs
        return true;
    }

    /**
     * Règles de validation
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ];
    }
}