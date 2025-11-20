<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        if ($manager->getRepository(User::class)->count([]) > 0) {
            return;
        }

        $user = (new User())
            ->setFirstName('Super')
            ->setLastName('Admin')
            ->setEmail('admin@savegabes.org')
            ->setPhoneNumber('+21600000000')
            ->setStatus(User::STATUS_ACTIVE)
            ->setRoles([User::ROLE_ADMIN, User::ROLE_USER]);

        $user->setPassword($this->passwordHasher->hashPassword($user, 'admin123'));
        $manager->persist($user);
        $manager->flush();
    }
}
