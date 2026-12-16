<?php

use Flarum\Extend;
use Illuminate\Contracts\Container\Container;

return [
    (new Extend\Frontend('forum'))->js(__DIR__.'/js/forum.js'),
    new Extend\Locales(__DIR__.'/locale'),
    new class implements Extend\ExtenderInterface {
        public function extend(Container $container, ?\Flarum\Extension\Extension $extension = null): void
        {
            // All FoF OAuth entry points and its frontend attribute resolve this
            // same service. Disabling the final provider must not change policy.
            $container->bind(\FoF\OAuth\OAuthOnly::class, \SmartTeachCN\ThirdPartyLoginOnly\OAuthOnly::class);
        }
    },
];
