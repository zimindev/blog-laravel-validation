<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Post::class);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'alpha_dash', 'unique:posts'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => str($this->input('slug') ?: $this->input('title'))->slug()->value()]);
    }
}
