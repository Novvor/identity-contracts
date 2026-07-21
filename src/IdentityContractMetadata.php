<?php

namespace Novvor\IdentityContracts;

final readonly class IdentityContractMetadata
{
    /**
     * @param list<int> $supportedSdkMajorVersions
     * @param array<string, bool> $features
     */
    public function __construct(
        public string $contractVersion,
        public string $minimumSdkVersion,
        public array $supportedSdkMajorVersions,
        public array $features,
    ) {
    }
}
