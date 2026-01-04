<?php

namespace App\Controller\UpdatesController;

use App\Entity\User;
use App\Form\ProfileUpdateForm\UpdateEmailType;
use App\Form\ProfileUpdateForm\UpdateNameType;
use App\Form\ProfileUpdateForm\UpdateNumberType;
use App\Form\ProfileUpdateForm\UpdatePasswordType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('update/')]
final class UserUpdatesController extends AbstractController
{
    private function handleUpdateForm(
        FormInterface $form,
        EntityManagerInterface $manager,
        Request $request
    ): ?Response {
        $form->handleRequest($request);

        if (!$form->isSubmitted()) {
            return null;
        }

        if ($form->get('Abandon')->isClicked()) {
            return $this->redirectToRoute('user_profile');
        }

        if ($form->isValid()) {
            $entity = $form->getData();
            $entity->setUpdatedAt(new \DateTimeImmutable());
            $manager->flush();

            return $this->redirectToRoute('user_profile');
        }

        return null;
    }

    #[Route('name/{id}', name: 'name_edit', methods: ['GET', 'POST'])]
    public function editName(EntityManagerInterface $manager, User $user, Request $request): Response
    {
        if ($user !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(UpdateNameType::class, $user);

        if ($response = $this->handleUpdateForm($form, $manager, $request)) {
            return $response;
        }

        return $this->render('user/Updates/updateName.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('email/{id}', name: 'email_edit', methods: ['GET', 'POST'])]
    public function editEmail(EntityManagerInterface $manager, User $user, Request $request): Response
    {
        if ($user !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(UpdateEmailType::class, $user);

        if ($response = $this->handleUpdateForm($form, $manager, $request)) {
            return $response;
        }

        return $this->render('user/Updates/updateEmail.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('number/{id}', name: 'number_edit', methods: ['GET', 'POST'])]
    public function editNumber(EntityManagerInterface $manager, User $user, Request $request): Response
    {
        if ($user !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(UpdateNumberType::class, $user);

        if ($response = $this->handleUpdateForm($form, $manager, $request)) {
            return $response;
        }

        return $this->render('user/Updates/updateNumber.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('password/{id}', name: 'password_edit', methods: ['GET', 'POST'])]
    public function modifyPassword(EntityManagerInterface $manager, User $user, Request $request): Response
    {
        if ($user !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(UpdatePasswordType::class, $user);

        if ($response = $this->handleUpdateForm($form, $manager, $request)) {
            return $response;
        }

        return $this->render('user/Updates/modifyPassword.html.twig', [
            'form' => $form,
        ]);
    }
}
