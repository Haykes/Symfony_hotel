<?php

namespace App\DataFixtures;

use App\Entity\Manager;
use App\Entity\Establishment;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ManagerFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Création d'un établissement pour le manager spécifique
        $establishment = new Establishment();
        $establishment->setName('Establishment for Specific Manager')
            ->setCity('Specific City')
            ->setAdress('Specific Address')
            ->setDescription('Specific Description');

        $manager->persist($establishment);

        // Création d'un manager spécifique avec les identifiants souhaités
        $specificManager = new Manager();
        $specificManager->setFirstName('Manager')
            ->setLastName('Example')
            ->setEmail('manager@example.test')
            ->setPassword(password_hash(($_ENV['DEMO_MANAGER_PASSWORD'] ?? '') ?: bin2hex(random_bytes(24)), PASSWORD_DEFAULT))
            ->setRoles(['ROLE_MANAGER']) // Ajout du rôle ici
            ->setEstablishment($establishment);

        $manager->persist($specificManager);
        $manager->flush();
    }
}
