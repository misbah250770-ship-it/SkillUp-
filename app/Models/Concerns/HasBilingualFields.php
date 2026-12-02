<?php

namespace App\Models\Concerns;

trait HasBilingualFields
{
    public function translated(string $field): mixed
    {
        $locale = app()->getLocale();
        if ($locale === 'en') {
            $enField = $field . '_en';
            if (!empty($this->{$enField})) {
                return $this->{$enField};
            }
        }

        return $this->{$field};
    }
}
