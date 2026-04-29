<?php

namespace App\Core;

class Validator
{
    public static function appointment(array $data): array
    {
        $errors = [];

        if (strlen(trim($data['name'] ?? '')) < 2) {
            $errors['name'] = 'Name must be at least 2 characters.';
        }

        if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        }

        if (!preg_match('/^[0-9+\-\s]{7,18}$/', $data['phone'] ?? '')) {
            $errors['phone'] = 'Phone number must contain 7 to 18 valid characters.';
        }

        $preferred = strtotime($data['preferred_datetime'] ?? '');
        if (!$preferred || $preferred < strtotime('+1 hour')) {
            $errors['preferred_datetime'] = 'Choose a date and time at least one hour from now.';
        }

        if (strlen(trim($data['reason'] ?? '')) < 10) {
            $errors['reason'] = 'Reason must be at least 10 characters.';
        }

        return $errors;
    }
}
