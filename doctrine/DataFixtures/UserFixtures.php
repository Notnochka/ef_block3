<?php

namespace Doctrine\DataFixtures;

use Doctrine\Common\DataFixtures\FixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Doctrine\User;

class UserFixtures implements FixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $users = [
            ['name' => 'Иван', 'email' => 'ivan@example.com'],
            ['name' => 'Мария', 'email' => 'maria@example.com'],
            ['name' => 'Петр', 'email' => 'petr@example.com'],
            ['name' => 'Анна', 'email' => 'anna@example.com'],
            ['name' => 'Сергей', 'email' => 'sergey@example.com'],
        ];

        foreach ($users as $userData) {
            $user = new User();
            $user->setName($userData['name']);
            $user->setEmail($userData['email']);
            
            $manager->persist($user);
        }

        $manager->flush();
    }
}

