<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Support\Str;

trait NormalizaEmail
{
    /**
     * Pasa el correo a minúsculas antes de validar, para no rechazarlo por mayúsculas.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower(trim($this->input('email')))]);
        }
    }
}
