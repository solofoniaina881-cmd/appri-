<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\CsrfTokenBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\RememberMeBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\SecurityRequestAttributes;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

class LoginFormAuthentificatorAuthenticator extends AbstractLoginFormAuthenticator
{
    use TargetPathTrait;

    public const LOGIN_ROUTE = 'app_login';

    public function __construct(
        private UrlGeneratorInterface $urlGenerator
    ) {
    }

    public function authenticate(Request $request): Passport
    {
        $emailUser = $request->getPayload()->getString('EmailUser');

        $request->getSession()->set(
            SecurityRequestAttributes::LAST_USERNAME,
            $emailUser
        );

        return new Passport(
            new UserBadge($emailUser),
            new PasswordCredentials(
                $request->getPayload()->getString('password')
            ),
            [
                new CsrfTokenBadge(
                    'authenticate',
                    $request->getPayload()->getString('_csrf_token')
                ),
                new RememberMeBadge(),
            ]
        );
    }

    public function onAuthenticationSuccess(
        Request $request,
        TokenInterface $token,
        string $firewallName
    ): ?Response {

        $user = $token->getUser();
        $roles = $user->getRoles();

        // Redirection vers la page demandée avant connexion
        if ($targetPath = $this->getTargetPath(
            $request->getSession(),
            $firewallName
        )) {
            return new RedirectResponse($targetPath);
        }

        // Administrateur
        if (in_array('ROLE_ADMIN', $roles, true)) {
            return new RedirectResponse(
                $this->urlGenerator->generate('app_administrateur')
            );
        }

        // Manager
        if (in_array('ROLE_MANAGER', $roles, true)) {
            return new RedirectResponse(
                $this->urlGenerator->generate('app_manager')
            );
        }

        // Prestataire
        if (in_array('ROLE_PRESTATAIRE', $roles, true)) {
            return new RedirectResponse(
                $this->urlGenerator->generate('app_home')
            );
        }

        // Guide touristique
        if (in_array('ROLE_GUIDE', $roles, true)) {
            return new RedirectResponse(
                $this->urlGenerator->generate('app_home')
            );
        }

        // Utilisateur simple
        if (in_array('ROLE_USER', $roles, true)) {
            return new RedirectResponse(
                $this->urlGenerator->generate('app_utilisateur')
            );
        }

        return new RedirectResponse(
            $this->urlGenerator->generate('app_home')
        );
    }

    protected function getLoginUrl(Request $request): string
    {
        return $this->urlGenerator->generate(self::LOGIN_ROUTE);
    }
}