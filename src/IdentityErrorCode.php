<?php

namespace Novvor\IdentityContracts;

enum IdentityErrorCode: string
{
    case InvalidIssuer = 'invalid_issuer';
    case InvalidAudience = 'invalid_audience';
    case InvalidNonce = 'invalid_nonce';
    case InvalidState = 'invalid_state';
    case InvalidPkce = 'invalid_pkce';
    case InvalidSignature = 'invalid_signature';
    case MfaAssuranceMissing = 'identity_assurance_missing';
    case BackChannelLogoutInvalid = 'backchannel_logout_invalid';
}
