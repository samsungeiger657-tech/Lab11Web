<?php
class Form
{
    public static function input(string $label, string $name, string $type = 'text', string $value = ''): void
    {
        $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $safeValue = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        echo "<label for=\"{$safeName}\">{$safeLabel}</label>";
        echo "<input id=\"{$safeName}\" type=\"{$type}\" name=\"{$safeName}\" value=\"{$safeValue}\" required>";
    }
}
