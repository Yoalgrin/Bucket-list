<?php
// src/DataFixtures/WishFixtures.php

namespace App\DataFixtures;

use App\Entity\Wish;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class WishFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // 1) Thèmes perso (à ajuster à ton projet)
        $actions = ['Apprendre', 'Construire', 'Optimiser', 'Publier', 'Automatiser', 'Documenter', 'Prototyper', 'Terminer', 'Refactorer', 'Tester'];
        $sujets  = [
            'un bot de veille ESO', 'une API REST propre', 'un mini-jeu 2D', 'un dashboard Angular',
            'un outil de seed Symfony', 'une scène Blender', 'un build PvP efficace',
            'un système de login sécurisé', 'un plugin WordPress', 'un script Docker fiable',
            'un formulaire PHP validé côté serveur', 'une page Twig responsive', 'un addon ESO utile',
            'un tableau à l’huile', 'un modèle 3D prêt pour impression'
        ];
        $details = [
            'avec logs Pino et niveaux configurables',
            'compatible Docker Desktop',
            'documenté pas-à-pas pour débutants',
            'en respectant SOLID et KISS',
            'avec pagination et recherche',
            'pensé pour WebStorm et VS Code',
            'optimisé SEO (meta + schema.org)',
            'avec tests Jest/PHPUnit de base',
            'multi-environnements (.env)',
            'prêt pour déploiement sur VPS'
        ];

        // 2) Anti-doublon simple sur les titres
        $titles = [];

        for ($i = 0; $i < 30; $i++) {
            $wish = new Wish();

            // Dates cohérentes
            $createdMutable = $faker->dateTimeBetween('-1 years', 'now');
            $created = \DateTimeImmutable::createFromMutable($createdMutable);
            $updated = $created->modify('+' . mt_rand(0, 60) . ' days');

            // 3) Titre lisible (Actions + Sujets) + anti-doublon
            do {
                $title = $faker->randomElement($actions) . ' ' . $faker->randomElement($sujets);
            } while (isset($titles[$title]));
            $titles[$title] = true;

            // 4) Description “naturelle” + détail métier
            $phraseIntro = $faker->realTextBetween(60, 120); // petite intro FR crédible
            $phraseDetail = 'Détail : ' . $faker->randomElement($details) . '.';
            $description = $phraseIntro . ' ' . $phraseDetail;

            $wish
                ->setTitle($title)
                ->setDescription($description)
                ->setAuthor($faker->name())
                ->setIsPublished($faker->boolean(85))
                ->setDateCreated($created)
                ->setDateUpdated($updated);

            $manager->persist($wish);
        }

        $manager->flush();
    }
}
