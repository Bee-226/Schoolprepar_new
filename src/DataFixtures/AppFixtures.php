<?php

namespace App\DataFixtures;

use App\Entity\Etablissement;
use App\Entity\Evenement;
use App\Entity\Filiere;
use App\Entity\Utilisateur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Données de test réalistes pour SchoolPrepar.
 * Charge : 5 filières, 5 établissements, 5 événements, 5 utilisateurs.
 * Depuis TP4 : les mots de passe sont hachés via UserPasswordHasherInterface.
 */
class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        // ── Établissements ─────────────────────────────────────────────────
        $etab1 = (new Etablissement())
            ->setNom('IPNET Graduate School of Engineering')
            ->setVille('Libreville')->setAdresse('BP 12345, Libreville')
            ->setTelephone('+241 01 74 00 00')->setSiteWeb('https://www.ipnet.ga')
            ->setDescription('Grande école d\'ingénierie informatique au Gabon.');
        $manager->persist($etab1);

        $etab2 = (new Etablissement())
            ->setNom('Université Omar Bongo')
            ->setVille('Libreville')->setAdresse('BP 13131, Libreville')
            ->setTelephone('+241 01 73 20 00')->setSiteWeb('https://www.uob.ga')
            ->setDescription('Université nationale avec plusieurs facultés.');
        $manager->persist($etab2);

        $etab3 = (new Etablissement())
            ->setNom('Institut Africain d\'Informatique')
            ->setVille('Libreville')->setTelephone('+241 01 76 00 00')
            ->setSiteWeb('https://www.iai.ga')
            ->setDescription('Institut panafricain spécialisé en informatique.');
        $manager->persist($etab3);

        $etab4 = (new Etablissement())
            ->setNom('École Sup. de Technologie de Franceville')
            ->setVille('Franceville')->setTelephone('+241 02 11 00 00')
            ->setDescription('Formation technologique dans le Haut-Ogooué.');
        $manager->persist($etab4);

        $etab5 = (new Etablissement())
            ->setNom('École Nationale Supérieure Polytechnique')
            ->setVille('Libreville')->setTelephone('+241 01 78 00 00')
            ->setDescription('Formation d\'ingénieurs dans les domaines scientifiques.');
        $manager->persist($etab5);

        // ── Filières + liaisons ManyToMany avec les établissements ─────────
        $f1 = (new Filiere())
            ->setNom('Génie Logiciel')->setNiveau('Licence')->setDuree('3 ans')
            ->setDescription('Développement logiciel, architecture et qualité de code.')
            ->setDebouches('Développeur, architecte logiciel, chef de projet');
        $f1->addEtablissement($etab1)->addEtablissement($etab3);
        $manager->persist($f1);

        $f2 = (new Filiere())
            ->setNom('Web & Internet Mobile')->setNiveau('Licence')->setDuree('3 ans')
            ->setDescription('Développement web fullstack et applications mobiles.')
            ->setDebouches('Développeur web, développeur mobile, UX/UI designer');
        $f2->addEtablissement($etab1)->addEtablissement($etab2);
        $manager->persist($f2);

        $f3 = (new Filiere())
            ->setNom('Réseaux et Télécommunications')->setNiveau('Licence')->setDuree('3 ans')
            ->setDescription('Administration des réseaux, sécurité et infrastructure cloud.')
            ->setDebouches('Administrateur réseau, ingénieur sécurité, consultant');
        $f3->addEtablissement($etab3)->addEtablissement($etab5);
        $manager->persist($f3);

        $f4 = (new Filiere())
            ->setNom('Intelligence Artificielle')->setNiveau('Master')->setDuree('2 ans')
            ->setDescription('Machine learning, NLP et vision par ordinateur.')
            ->setDebouches('Data scientist, ingénieur IA, chercheur, MLOps engineer');
        $f4->addEtablissement($etab2)->addEtablissement($etab5);
        $manager->persist($f4);

        $f5 = (new Filiere())
            ->setNom('Systèmes Embarqués & IoT')->setNiveau('Licence')->setDuree('3 ans')
            ->setDescription('Microcontrôleurs, systèmes temps réel et Internet des objets.')
            ->setDebouches('Ingénieur embarqué, développeur IoT, ingénieur firmware');
        $f5->addEtablissement($etab4)->addEtablissement($etab5);
        $manager->persist($f5);

        // ── Événements (relation ManyToOne vers Filiere) ───────────────────
        $events = [
            ['Journée portes ouvertes IPNET 2025',          $f1, '2025-09-15 09:00', '2025-09-15 17:00', 'Découverte des labos et rencontre étudiants.'],
            ['Hackathon Web & Mobile 2025',                  $f2, '2025-10-10 08:00', '2025-10-11 20:00', '48h pour créer une appli web ou mobile innovante.'],
            ['Conférence : Sécurité des réseaux en Afrique', $f3, '2025-11-05 14:00', '2025-11-05 18:00', 'Experts locaux et internationaux sur la cybersécurité.'],
            ['Atelier : Introduction au Machine Learning',   $f4, '2025-10-20 10:00', '2025-10-20 16:00', 'Initiation pratique avec scikit-learn.'],
            ['Salon de l\'IoT Gabon 2025',                  $f5, '2025-12-01 08:00', '2025-12-02 18:00', 'Exposition de projets IoT des étudiants.'],
        ];
        foreach ($events as [$titre, $filiere, $debut, $fin, $desc]) {
            $ev = (new Evenement())
                ->setTitre($titre)->setFiliere($filiere)
                ->setDateDebut(new \DateTime($debut))
                ->setDateFin(new \DateTime($fin))
                ->setDescription($desc);
            $manager->persist($ev);
        }

        // ── Utilisateurs avec mots de passe hachés ────────────────────────
        $users = [
            ['Obame',  'Jean-Pierre', 'jp.obame@schoolprepar.ga',  ['ROLE_ADMIN'], 'Admin@1234'],
            ['Mba',    'Alice',       'alice.mba@schoolprepar.ga',  ['ROLE_USER'],  'User@1234'],
            ['Nguema', 'Patrick',     'p.nguema@schoolprepar.ga',   ['ROLE_USER'],  'User@1234'],
            ['Ella',   'Sophie',      's.ella@schoolprepar.ga',     ['ROLE_USER'],  'User@1234'],
            ['Ndong',  'Christian',   'c.ndong@schoolprepar.ga',    ['ROLE_USER'],  'User@1234'],
        ];
        foreach ($users as [$nom, $prenom, $email, $roles, $plainPassword]) {
            $user = (new Utilisateur())
                ->setNom($nom)->setPrenom($prenom)
                ->setEmail($email)->setRoles($roles);

            // Le mot de passe est haché ici – jamais stocké en clair en base
            $user->setPassword($this->passwordHasher->hashPassword($user, $plainPassword));
            $manager->persist($user);
        }

        $manager->flush();
    }
}
