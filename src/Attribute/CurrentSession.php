<?php

declare(strict_types=1);

namespace Componenta\Auth\Session\App\Attribute;

use Attribute;
use Componenta\Auth\Session\AuthSession;
use Componenta\DI\Resolver\Parameter\Request\RequestObjectSourceInterface;

#[Attribute(Attribute::TARGET_PARAMETER)]
final readonly class CurrentSession implements RequestObjectSourceInterface
{
    /** @return class-string<AuthSession> */
    public function objectType(): string
    {
        return AuthSession::class;
    }
}
