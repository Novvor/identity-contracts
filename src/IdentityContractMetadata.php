<?php

namespace Novvor\IdentityContracts;

final readonly class IdentityContractMetadata
{
    /**
     * @param list<int> $supportedSdkMajorVersions
     * @param list<string> $features
     */
    public function __construct(
        public string $contractVersion,
        public string $minimumSdkVersion,
        public array $supportedSdkMajorVersions,
        public array $features,
    ) {
    }
}
