<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class NoScriptRule implements Rule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        // Pattern untuk mendeteksi script berbahaya
        $dangerous_patterns = [
            // Script tags
            '/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/mi',

            // JavaScript protocol
            '/javascript:/i',

            // Event handlers (onclick, onload, dll)
            '/on\w+\s*=/i',

            // Dangerous tags
            '/<iframe/i',
            '/<object/i',
            '/<embed/i',
            '/<applet/i',

            // Meta refresh redirect
            '/<meta[^>]*http-equiv[^>]*refresh/i',

            // Form tags (untuk prevent form injection)
            '/<form/i',

            // Link tags dengan javascript
            '/<link[^>]*href[^>]*javascript:/i',

            // Style tags dengan expression
            '/<style[^>]*>[^<]*expression\s*\(/i',

            // Data URLs dengan script
            '/data:[^;]*;[^;]*script/i',
        ];

        // Cek setiap pattern
        foreach ($dangerous_patterns as $pattern) {
            if (preg_match($pattern, $value)) {
                return false;
            }
        }

        // Cek untuk HTML entities yang bisa di-decode jadi script
        $decoded = html_entity_decode($value, ENT_QUOTES, 'UTF-8');
        if ($decoded !== $value) {
            // Jika ada HTML entities, cek ulang patterns pada decoded version
            foreach ($dangerous_patterns as $pattern) {
                if (preg_match($pattern, $decoded)) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Field :attribute mengandung konten yang tidak diizinkan (script, HTML berbahaya, dll).';
    }
}
