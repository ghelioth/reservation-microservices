<?php

namespace App\EventListener;

use Symfony\Component\Security\Http\Event\LogoutEvent;
use Doctrine\ORM\EntityManagerInterface;

readonly class BeforeLogoutListener
{
    public function __construct(private EntityManagerInterface $manager)
    {

    }

    public function onLogout(LogoutEvent $event): void
    {
        $user = $event->getToken()?->getUser();

        if (!is_object($user)) {
            return;
        }

        $user?->setIsActive(false);

        $this->manager->flush();
    }
}