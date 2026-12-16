<?php

namespace SmartTeachCN\ThirdPartyLoginOnly;

/** The installed policy, not IdP health or provider count, controls member access. */
final class OAuthOnly extends \FoF\OAuth\OAuthOnly
{
    public function active(): bool
    {
        return true;
    }
}
