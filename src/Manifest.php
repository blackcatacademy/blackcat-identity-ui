<?php

declare(strict_types=1);

namespace BlackCat\Identity\Ui;

/**
 * Auto-generated descriptor stub to anchor blackcat-identity-ui source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-identity-ui';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'React/TS Identity dashboard.',
            'integrations' => 'Visual layer for identity/consent/governance flows; consumes `blackcat-auth` + `blackcat-identity` APIs.',
            'status' => 'bootstrap',
        ];
    }
}
