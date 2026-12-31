<?php

'phone' => ['required', function (string $attribute, mixed $value, Closure $fail) {
    if (! preg_match('/^\+380\d{9}$/', (string) $value)) {
        $fail('Enter the phone in the format +380XXXXXXXXX');
    }
}],
