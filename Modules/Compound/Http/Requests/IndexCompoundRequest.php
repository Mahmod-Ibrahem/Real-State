<?php

namespace Modules\Compound\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexCompoundRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function search(): ?string
    {
        return $this->string('search')->trim()->toString() ?: null;
    }
}
