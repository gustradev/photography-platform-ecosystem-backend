<?php

namespace App\Services;

class ChatSecurityService
{
    protected array $piiPatterns = [
        'email' => '/\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Z|a-z]{2,}\b/',
        'phone' => '/\b(?:\+62|62)?[\s-]?(\d{3,4})[-\s]?(\d{3,4})[-\s]?(\d{3,4})\b/',
        'bank_account' => '/\b\d{8,20}\b/',
        'credit_card' => '/\b(?:\d{4}[-\s]?){3}\d{4}\b/',
    ];

    public function detectPII(string $content): array
    {
        $detected = [];

        foreach ($this->piiPatterns as $type => $pattern) {
            if (preg_match($pattern, $content)) {
                $detected[] = $type;
            }
        }

        return $detected;
    }

    public function blurContent(string $content): string
    {
        $blurred = $content;

        foreach ($this->piiPatterns as $type => $pattern) {
            $blurred = preg_replace_callback($pattern, function ($match) {
                return str_repeat('*', strlen($match[0]));
            }, $blurred);
        }

        return $blurred;
    }

    public function scanMessage(string $content): array
    {
        $containsPii = $this->detectPII($content);

        return [
            'contains_pii' => !empty($containsPii),
            'pii_types' => $containsPii,
            'content_safe' => empty($containsPii),
        ];
    }
}