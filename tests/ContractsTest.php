<?php

declare(strict_types=1);

namespace Novvor\IdentityContracts\Tests;

use Novvor\IdentityContracts\ClaimNames;
use Novvor\IdentityContracts\IdentityContractMetadata;
use Novvor\IdentityContracts\OidcSecurityProfile;
use Novvor\IdentityContracts\IdentityErrorCode;
use Novvor\IdentityContracts\MfaAssurance;
use PHPUnit\Framework\TestCase;

final class ContractsTest extends TestCase
{
    public function test_wire_values_are_stable(): void
    {
        self::assertSame('sub', ClaimNames::SUBJECT);
        self::assertSame('invalid_signature', IdentityErrorCode::InvalidSignature->value);
    }

    public function test_mfa_recency_requires_verified_recent_authentication(): void
    {
        $assurance = new MfaAssurance(['pwd', 'mfa'], 'urn:novvor:acr:mfa', 950, true);

        self::assertTrue($assurance->isRecent(60, 1000));
        self::assertFalse($assurance->isRecent(30, 1000));
        self::assertFalse((new MfaAssurance(['pwd'], 'urn:novvor:acr:pwd', 999, false))->isRecent(60, 1000));
    }

    public function test_metadata_preserves_supported_versions_and_features(): void
    {
        $metadata = new IdentityContractMetadata('1.0', '1.0.0', [1], ['backchannel_logout' => true]);

        self::assertSame([1], $metadata->supportedSdkMajorVersions);
        self::assertTrue($metadata->features['backchannel_logout']);
    }

    public function test_high_assurance_profile_is_a_stable_wire_contract(): void
    {
        self::assertSame('novvor-high-assurance-v1', OidcSecurityProfile::HIGH_ASSURANCE_V1);
        self::assertContains('private_key_jwt', OidcSecurityProfile::HIGH_ASSURANCE_FEATURES);
        self::assertContains('dpop', OidcSecurityProfile::HIGH_ASSURANCE_FEATURES);
    }
}
