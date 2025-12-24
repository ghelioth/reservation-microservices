<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Faker\Generator;

class AppFixtures extends Fixture
{
    /**
     * @var Generator
     */
    private Generator $faker;
    public function __construct()
    {
        $this->faker = Factory::create('fr_FR');
    }
    public function load(ObjectManager $manager): void

    // fixtures for user
    {
        for ($i = 0; $i < 10; $i++) {
            $user = new User();
            $user->setEmail($this->faker->email())
                ->setFullName($this->faker->name())
                ->setPhone($this->faker->phoneNumber())
                ->setIsActive($this->faker->boolean())
                ->setRoles(['USER_ROLE'])
                ->setPlainPassword($this->faker->password());

            $manager->persist($user);
        }

        $manager->flush();
    }
}