<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    function setting(string|array $key, mixed $default = null): mixed
    {
        if (is_array($key)) {
            foreach ($key as $name => $value) {
                setting($name, $value);
            }
            return null;
        }

        return Setting::getValue($key, $default);
    }
}

if (! function_exists('setting_set')) {
    function setting_set(string $key, mixed $value): void
    {
        Setting::setValue($key, $value);
    }
}
