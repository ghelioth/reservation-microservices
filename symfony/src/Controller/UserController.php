<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ProfileUpdateForm\UpdateEmailType;
use App\Form\ProfileUpdateForm\UpdateNameType;
use App\Form\ProfileUpdateForm\UpdateNumberType;
use App\Form\ProfileUpdateForm\UpdatePasswordType;
use App\Form\UserRegistrationType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

#[Route('/')]
final class UserController extends AbstractController
{
    #[Route('user', name: 'user_list', methods: ['GET'])]
    public function index(UserRepository $repository): Response
    {
        $users = $repository->findAll();
        return $this->render('user/index.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('register', name: 'new_user', methods: ['GET', 'POST'])]
    public function new(EntityManagerInterface $manager, Request $request): Response
    {
        $user = new User();
        $form = $this->createForm(UserRegistrationType::class, $user);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // $form->getData() holds the submitted values
            // but, the original `$task` variable has also been updated

            $user = $form->getData();
            $user->setIsActive(false);

            $manager->Persist($user);
            $manager->flush();

            return $this->redirectToRoute('user_login');
        }

        return $this->render('user/register.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('login', name: 'user_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('user/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error
        ]);
    }

    #[Route('logout', name: 'user_logout')]
    public function logout(): void
    {
        // Nothing to do here
    }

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
            return $this->redirectToRoute('app_home_page');
        }

        if ($form->isValid()) {
            $entity = $form->getData();
            $entity->setUpdatedAt(new \DateTimeImmutable());
            $manager->flush();

            return $this->redirectToRoute('user_list');
        }

        return null;
    }

    #[Route('update/name/{id}', name: 'name_edit', methods: ['GET', 'POST'])]
    public function editName(EntityManagerInterface $manager, User $user, Request $request): Response
    {
        $form = $this->createForm(UpdateNameType::class, $user);

        if ($response = $this->handleUpdateForm($form, $manager, $request)) {
            return $response;
        }

        return $this->render('user/Updates/updateName.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('update/email/{id}', name: 'email_edit', methods: ['GET', 'POST'])]
    public function editEmail(EntityManagerInterface $manager, User $user, Request $request): Response
    {
        $form = $this->createForm(UpdateEmailType::class, $user);

        if ($response = $this->handleUpdateForm($form, $manager, $request)) {
            return $response;
        }

        return $this->render('user/Updates/updateEmail.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('update/number/{id}', name: 'number_edit', methods: ['GET', 'POST'])]
    public function editNumber(EntityManagerInterface $manager, User $user, Request $request): Response
    {
        $form = $this->createForm(UpdateNumberType::class, $user);

        if ($response = $this->handleUpdateForm($form, $manager, $request)) {
            return $response;
        }

        return $this->render('user/Updates/updateNumber.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('update/password/{id}', name: 'password_edit', methods: ['GET', 'POST'])]
    public function modifyPassword(EntityManagerInterface $manager, User $user, Request $request): Response
    {
        $form = $this->createForm(UpdatePasswordType::class, $user);

        if ($response = $this->handleUpdateForm($form, $manager, $request)) {
            return $response;
        }

        return $this->render('user/Updates/modifyPassword.html.twig', [
            'form' => $form,
        ]);
    }
}