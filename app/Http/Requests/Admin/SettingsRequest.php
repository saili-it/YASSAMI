<?php

namespace App\Http\Requests\Admin;

use App\Support\Phone;
use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    protected function prepareForValidation(): void
    {
        $trimmed = collect(['contact_phone', 'contact_email', 'contact_address', 'instagram_url', 'facebook_url', 'tiktok_url', 'meta_pixel_id'])
            ->mapWithKeys(fn (string $key) => [$key => trim((string) $this->input($key)) ?: null])
            ->all();

        // Format attendu par wa.me : 212XXXXXXXXX
        // « 35 », « 35,50 », « 35 DH » → « 35.50 » ; vide = frais « à confirmer ».
        $fee = trim(str_ireplace(['dh', ' '], '', (string) $this->input('delivery_fee')));

        $this->merge($trimmed + [
            'whatsapp_number' => Phone::toInternational($this->input('whatsapp_number')),
            'delivery_fee' => $fee === '' ? null : str_replace(',', '.', $fee),
        ]);
    }

    public function rules(): array
    {
        return [
            'whatsapp_number' => ['nullable', 'regex:/^212[5-7]\d{8}$/'],
            'delivery_fee' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'contact_phone' => ['nullable', 'string', 'max:30', 'regex:/^[\d\s+().-]+$/'],
            'contact_email' => ['nullable', 'email:rfc', 'max:150'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'instagram_url' => ['nullable', 'url:https', 'max:255'],
            'facebook_url' => ['nullable', 'url:https', 'max:255'],
            'tiktok_url' => ['nullable', 'url:https', 'max:255'],
            // Identifiant Meta Pixel : uniquement des chiffres (injecté dans un script, jamais de texte libre).
            'meta_pixel_id' => ['nullable', 'regex:/^\d{8,20}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'whatsapp_number.regex' => 'Numéro WhatsApp marocain invalide. Exemples acceptés : 06 12 34 56 78 ou +212 6 12 34 56 78.',
            'contact_phone.regex' => 'Le téléphone ne peut contenir que des chiffres, des espaces et les caractères + ( ) . -',
            '*.url' => 'Saisissez une adresse complète commençant par https://',
            'meta_pixel_id.regex' => 'L’identifiant Meta Pixel ne contient que des chiffres (ex. 1677180357147477).',
        ];
    }

    public function attributes(): array
    {
        return [
            'whatsapp_number' => 'numéro WhatsApp',
            'delivery_fee' => 'frais de livraison',
            'contact_phone' => 'téléphone',
            'contact_email' => 'e-mail',
            'contact_address' => 'adresse',
            'instagram_url' => 'lien Instagram',
            'facebook_url' => 'lien Facebook',
            'tiktok_url' => 'lien TikTok',
            'meta_pixel_id' => 'identifiant Meta Pixel',
        ];
    }
}
