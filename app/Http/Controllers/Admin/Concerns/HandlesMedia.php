<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Support\Media;
use Illuminate\Foundation\Http\FormRequest;

trait HandlesMedia
{
    /**
     * @param  array<string, mixed>  $data
     */
    protected function applyImageUpload(
        FormRequest $request,
        array &$data,
        string $field,
        string $directory,
        ?string $currentPath,
        ?string $removeField = null
    ): void {
        unset($data[$field]);

        if ($removeField !== null) {
            unset($data[$removeField]);

            if ($request->boolean($removeField)) {
                Media::delete($currentPath);
                $data[$field] = null;
            }
        }

        if ($request->hasFile($field)) {
            Media::delete($currentPath);
            $data[$field] = Media::store($request->file($field), $directory);
        }
    }
}
