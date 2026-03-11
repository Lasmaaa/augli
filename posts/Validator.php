<?php
class Validator
{
    public static function string($value, $min = 2, $max = 40)
    {
        if (!is_string($value)) {
            return false;
        }

        $value = trim($value);

        return strlen($value) >= $min && strlen($value) <= $max;
    }
}
