<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferRequest extends FormRequest
{

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'recipient_email' => ['required', 'email', 'exists:users,email'],
            'amount' => ['required', 'numeric', 'min:0.01'],
        ];
    }

    /**
     * Convert validated amount to cents in a safe place.
     */
    public function amountCents(): int
    {
        // Avoid float rounding issues: multiply then round to int.
        return (int) round($this->input('amount') * 100);
    }

    public function idempotencyKey(): ?string
    {
        return $this->header('Idempotency-Key') ?? null;
    }
}
