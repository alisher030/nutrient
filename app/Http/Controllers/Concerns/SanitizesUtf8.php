<?php

declare(strict_types=1);

namespace App\Http\Controllers\Concerns;

trait SanitizesUtf8
{
    /**
     * Recursively sanitize UTF-8 encoding in arrays and objects
     */
    protected function sanitizeUtf8($data)
    {
        if (is_array($data)) {
            return array_map([$this, 'sanitizeUtf8'], $data);
        }
        
        if (is_object($data)) {
            $data = json_decode(json_encode($data), true);
            return $this->sanitizeUtf8($data);
        }
        
        if (is_string($data)) {
            // Remove invalid UTF-8 characters
            return mb_convert_encoding($data, 'UTF-8', 'UTF-8');
        }
        
        return $data;
    }
}
