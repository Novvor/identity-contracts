<?php

namespace Novvor\IdentityContracts;

final class ClaimNames
{
    public const SUBJECT = 'sub';
    public const AUTHENTICATION_METHODS = 'amr';
    public const ASSURANCE_CLASS = 'acr';
    public const AUTHENTICATED_AT = 'auth_time';
    public const SESSION_ID = 'sid';
    public const CONTRACT_VERSION = 'identity_contract_version';

    private function __construct()
    {
    }
}
