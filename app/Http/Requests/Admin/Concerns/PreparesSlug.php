<?php

namespace App\Http\Requests\Admin\Concerns;

use Illuminate\Support\Str;

trait PreparesSlug
{
    protected function prepareSlug(string $source = 'title'): void
    {
        $slug = $this->input('slug');
        $base = is_string($slug) && trim($slug) !== '' ? $slug : $this->input($source);

        if (is_string($base) && trim($base) !== '') {
            $this->merge(['slug' => Str::slug($base)]);
        }
    }
}
