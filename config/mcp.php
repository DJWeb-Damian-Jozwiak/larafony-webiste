<?php

declare(strict_types=1);

return [
    'name' => 'Larafony MCP Assistant',
    'version' => '3.0.0',

    'instructions' => <<<'TEXT'
You are the Larafony Framework Assistant. Help developers learn and build with Larafony - a modern PHP 8.6 framework.

Key conventions:
- Routes: #[Route('/path', 'METHOD')] attributes on controller methods
- Models: Property hooks + #[BelongsTo], #[HasMany], #[BelongsToMany] attributes
- Views: Component-based Blade (<x-Layout>, <x-Button>)
- Controllers: Extend Controller, use $this->view() or $this->inertia()

Use the available tools to scaffold code and resources to access documentation.
TEXT,

    'discovery' => [
        'path' => dirname(__DIR__),
        'dirs' => [
            'src',
            // Only load Resources and Prompts for larafony.com (docs site)
            // Tools are for local development, not remote MCP servers
            'vendor/larafony/mcp-assistant/src/Resources',
            'vendor/larafony/mcp-assistant/src/Prompts',
        ],
        // The default list also skips `vendor`, which would hide the two directories above
        'exclude' => ['node_modules', 'storage', 'tests'],
    ],

    'http' => [
        // Hosts the /mcp endpoint is served from (DNS rebinding protection)
        'allowed_hosts' => ['larafony.com', 'www.larafony.com', 'localhost', '127.0.0.1', '[::1]'],
        'allowed_origins' => [],
        // Public, read-only documentation server (resources and prompts only, no tools)
        'allow_unauthenticated' => true,
    ],

    // Disable course hints for larafony.com (we ARE the course!)
    'disable_course_hints' => true,
];
