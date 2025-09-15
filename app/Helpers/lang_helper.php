<?php

use Config\Services;

if (!function_exists('lang_line')) {
    function lang_line(string $key, ?string $default = null, array $args = [])
    {
        $language = Services::language();
        $line = $language->getLine($key);

        if ($line === null) {
            $line = $language->getLine("App.$key");
        }

        if ($line === null) {
            $line = lang($key);
        }

        if ($line === $key || $line === "App.$key") {
            return $default ?? $key;
        }

        return empty($args) ? $line : strtr($line, $args);
    }
}
