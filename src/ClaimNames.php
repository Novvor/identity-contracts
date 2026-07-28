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
    public const TOKEN_USE = 'token_use';
    public const AUTHORIZED_PARTY = 'azp';
    public const CLIENT_ID = 'client_id';
    public const TENANT_ID = 'tenant_id';
    public const TOKEN_ID = 'jti';
    public const CONFIRMATION = 'cnf';
    public const DPOP_THUMBPRINT = 'jkt';

    private function __construct()
    {
    }
}
