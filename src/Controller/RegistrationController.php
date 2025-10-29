<?php

namespace App\Controller;

use App\Entity\User;
use DateTimeImmutable;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Gumlet\ImageResize;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, Security $security, EntityManagerInterface $entityManager): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            
            $plainPassword = $form->get('plainPassword')->getData();
            // encode the plain password
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));
            $user->setCreatedAt(new DateTimeImmutable('now'));
            $entityManager->persist($user);
            $entityManager->flush();

            $avatar = $form->get('avatar')->getData();
            if ($avatar) {
                $avatarExt = pathinfo($avatar->getClientOriginalName(), PATHINFO_EXTENSION);
                //dd($avatarExt);
                $directory = str_replace('\\', "/", $this->getParameter('avatar_directory'));
                $avatar->move($directory, "default." . $avatarExt);
                $imageResized = new ImageResize($directory . "default." . $avatarExt);
                $imageResized->resize(200, 200);
                $imageResized->save($directory . "image" . $user->getId() . ".webp", IMAGETYPE_WEBP);
                unlink($directory . "default." . $avatarExt);
            }

            // do anything else you need here, like send an email

            return $security->login($user, 'form_login', 'main');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form
        ]);
    }
}
