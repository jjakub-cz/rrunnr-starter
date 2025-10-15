<?php
namespace Security\Api;

final class SecurityTxtController
{
    public function show(): string
    {
        $lines = [
            'Contact: mailto:security@example.com',
            'Expires: 2099-01-01T00:00:00Z',
            'Preferred-Languages: en, cs',
            'Policy: https://example.com/security-policy'
        ];

        return implode("\n", $lines) . "\n";
    }
}
