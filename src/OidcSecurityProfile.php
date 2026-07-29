<?php

namespace Novvor\IdentityContracts;

final class OidcSecurityProfile
{
    public const STANDARD = 'standard';
    public const HIGH_ASSURANCE_V1 = 'novvor-high-assurance-v1';

    public const HIGH_ASSURANCE_FEATURES = [
        'authorization_code',
        'pkce_s256',
        'rfc9207',
        'par',
        'jarm',
        'dpop',
        'private_key_jwt',
    ];

    private function __construct() {}
}
