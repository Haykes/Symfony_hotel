<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class UserFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $user = new User();
        $user->setEmail('admin@example.test');
        $user->setRoles(['ROLE_ADMIN']);

        // Hash the password using the default algorithm
        $password = ($_ENV['DEMO_ADMIN_PASSWORD'] ?? '') ?: bin2hex(random_bytes(24));
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $user->setPassword($hashedPassword);

        $manager->persist($user);
        $manager->flush();
    }
}
