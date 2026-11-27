<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WijzigLeverancierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'naam' => ['required', 'string', 'max:100'],
            'contactpersoon' => ['required', 'string', 'max:100'],
            'leveranciernummer' => ['required', 'string', 'max:20'],
            'mobiel' => ['required', 'string', 'max:20'],
            'straat' => ['required', 'string', 'max:100'],
            'huisnummer' => ['required', 'string', 'max:10'],
            'postcode' => ['required', 'string', 'max:6'],
            'stad' => ['required', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'naam' => 'naam',
            'contactpersoon' => 'contactpersoon',
            'leveranciernummer' => 'leveranciernummer',
            'mobiel' => 'mobiel',
            'straat' => 'straatnaam',
            'huisnummer' => 'huisnummer',
            'postcode' => 'postcode',
            'stad' => 'stad',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Het veld :attribute is verplicht.',
            'max' => 'Het veld :attribute mag maximaal :max tekens zijn.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'naam' => trim((string) $this->input('naam')),
            'contactpersoon' => trim((string) $this->input('contactpersoon')),
            'leveranciernummer' => trim((string) $this->input('leveranciernummer')),
            'mobiel' => trim((string) $this->input('mobiel')),
            'straat' => trim((string) $this->input('straat')),
            'huisnummer' => trim((string) $this->input('huisnummer')),
            'postcode' => trim((string) $this->input('postcode')),
            'stad' => trim((string) $this->input('stad')),
        ]);
    }
}
