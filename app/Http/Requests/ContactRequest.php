<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            // One line only: these end up in mail headers.
            'name' => ['required', 'string', 'max:120', 'not_regex:/[\r\n]/'],
            'email' => ['required', 'string', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\-\s]+$/'],
            'body' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Please write your name.',
            'email.required' => 'I need an email address to reply to.',
            'email.email' => 'That email address does not look right.',
            'phone.regex' => 'Use digits only, with + for the country code.',
            'body.required' => 'Please write a message.',
            'body.min' => 'Please write a little more, at least 10 characters.',
        ];
    }

    /** People never see this field. Only form-filling bots do. */
    public function isBot(): bool
    {
        return $this->filled('website');
    }

    protected function getRedirectUrl(): string
    {
        return route('home').'#contact';
    }
}
