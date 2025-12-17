<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserController extends AbstractController
{
    #[Route('/create-admin', name: 'create_admin')]
public function createAdmin(
    UserPasswordHasherInterface $passwordHasher,
    EntityManagerInterface $em
): Response {
    $user = new User();
    $user->setEmail('admin@example.com');
    $user->setRoles(['ROLE_ADMIN']);

    $hashedPassword = $passwordHasher->hashPassword(
        $user,
        'admin123'
    );

    $user->setPassword($hashedPassword);

    $em->persist($user);
    $em->flush();

    return new Response('Admin created');
}

}
