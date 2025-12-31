<?php

namespace App\EventListener;

use Symfony\Component\Security\Http\Event\InteractiveLoginEvent;
use Doctrine\ORM\EntityManagerInterface;

class AfterLoginListener
{
    public function __construct(private EntityManagerInterface $manager)
    {
    }

    public function onLogin(InteractiveLoginEvent $event): void
    {
        $user = $event->getAuthenticationToken()->getUser();

        if (!is_object($user)) {
            return;
        }

        $user?->setIsActive(true);

        $this->manager->flush();
    }
}