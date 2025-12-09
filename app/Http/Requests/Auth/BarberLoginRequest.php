<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Request de validation pour la connexion du barbier
 */
class BarberLoginRequest extends FormRequest
{
    /**
     * Déterminer si l'utilisateur est autorisé à faire cette requête
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Obtenir les règles de validation
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'secret_code' => [
                'required',
                'string',
                'size:4',
                'regex:/^[0-9]{4}$/',
            ],
        ];
    }

    /**
     * Obtenir les messages de validation personnalisés
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'secret_code.required' => 'Le code secret est obligatoire.',
            'secret_code.size' => 'Le code secret doit contenir exactement 4 chiffres.',
            'secret_code.regex' => 'Le code secret doit contenir uniquement des chiffres.',
        ];
    }

    /**
     * Authentifier le barbier avec le code secret
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $user = User::where('role', 'coiffeur')
            ->where('secret_code', $this->secret_code)
            ->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'secret_code' => 'Code secret invalide.',
            ]);
        }

        Auth::login($user);

        request()->session()->regenerate();
    }
}
