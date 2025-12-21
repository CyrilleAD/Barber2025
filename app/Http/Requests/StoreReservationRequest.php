<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Request de validation pour la création d'une réservation
 * Interface publique (pas d'authentification)
 */
class StoreReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Route publique, pas besoin d'autorisation
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'availability_id' => ['required', 'integer', 'exists:availabilities,id'],
            'full_name' => ['required', 'string', 'max:120', 'min:3'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[0-9+\s\.\-\(\)]+$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Messages personnalisés pour les erreurs de validation
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'availability_id.required' => 'Veuillez sélectionner un créneau horaire.',
            'availability_id.exists' => 'Le créneau sélectionné n\'existe pas.',
            'full_name.required' => 'Votre nom complet est obligatoire.',
            'full_name.min' => 'Votre nom doit contenir au moins 3 caractères.',
            'full_name.max' => 'Votre nom ne peut pas dépasser 120 caractères.',
            'phone.required' => 'Votre numéro de téléphone est obligatoire.',
            'phone.regex' => 'Le format du numéro de téléphone est invalide.',
            'phone.max' => 'Le numéro de téléphone est trop long.',
            'email.email' => 'L\'adresse email n\'est pas valide.',
            'email.max' => 'L\'email ne peut pas dépasser 150 caractères.',
            'note.max' => 'Votre note ne peut pas dépasser 500 caractères.',
        ];
    }

    /**
     * Préparer les données pour validation
     * Nettoyer les espaces
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'full_name' => trim($this->full_name ?? ''),
            'phone' => trim($this->phone ?? ''),
            'email' => trim($this->email ?? '') ?: null,
            'note' => trim($this->note ?? '') ?: null,
        ]);
    }
}
