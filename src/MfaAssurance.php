<?php

namespace Novvor\IdentityContracts;

final readonly class MfaAssurance
{
    /** @param array<int, string> $authenticationMethods */
    public function __construct(
        public array $authenticationMethods,
        public string $assuranceClass,
        public int $authenticatedAt,
        public bool $mfaVerified,
    ) {
    }

    public function isRecent(int $maxAgeSeconds, ?int $now = null): bool
    {
        return $this->mfaVerified && $this->authenticatedAt >= (($now ?? time()) - $maxAgeSeconds);
    }
}
