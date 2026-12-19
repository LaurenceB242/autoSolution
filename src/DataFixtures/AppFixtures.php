<?php

namespace App\DataFixtures;
use App\Entity\User;
use App\Entity\Voiture;
use App\Entity\Galerie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Faker\Factory;

class AppFixtures extends Fixture
{
    /**
     * c'est une fonction qui utilise ObjectManager permettant d'utilisé les fixtures (fausses données)
     * et il retourne rien
     *
     * @param ObjectManager $manager
     * @return void
     */
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $admin = new User();
        $admin->setEmail('admin@autosolution.be')
            ->setPrenom('Admin')
            ->setNom('AutoSolution')
            ->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->hasher->hashPassword($admin, 'Admin#2027!'));
        $manager->persist($admin);
        $modeles = [
            'Renault'    => ['Clio', 'Megane', 'Captur'],
            'Peugeot'    => ['208', '308', '3008'],
            'Volkswagen' => ['Golf', 'Polo', 'Tiguan'],
            'BMW'        => ['Serie 1', 'Serie 3', 'X1'],
            'Audi'       => ['A3', 'A4', 'Q3'],
            'Toyota'     => ['Yaris', 'Corolla', 'RAV4'],
        ];
        $carburants    = ['Essence', 'Diesel', 'Hybride', 'Electrique'];
        $transmissions = ['Manuelle', 'Automatique'];
        
        for ($i = 1; $i <= 30; $i++) {
            $voiture = new Voiture();

            $marque = $faker->randomElement(array_keys($modeles));
            $modele = $faker->randomElement($modeles[$marque]);
            $imageCover = "https://picsum.photos/id/" . $i . "/1000/600";
            $description = join("\n\n", $faker->paragraphs(3));
            $options = join(', ', $faker->words(6));

            $voiture->setMarque($marque)
                ->setModele($modele)
                ->setImageCover($imageCover)
                ->setKm($faker->numberBetween(5000, 250000))
                ->setPrix(number_format($faker->randomFloat(2, 3000, 60000), 2, '.', ''))
                ->setNbProprietaires($faker->numberBetween(1, 5))
                ->setCylindre($faker->randomElement([999, 1200, 1400, 1600, 2000, 2500]))
                ->setPuissance($faker->numberBetween(60, 250))
                ->setCarburant($faker->randomElement($carburants))
                ->setAnneeCirculation($faker->numberBetween(2008, 2024))
                ->setTransmission($faker->randomElement($transmissions))
                ->setDescription($description)
                ->setOptions($options);

            $manager->persist($voiture);

            $nbImages = rand(2, 5);
            for ($j = 1; $j <= $nbImages; $j++) {
                $galerie = new Galerie();
                $galerie->setPath("https://picsum.photos/id/" . ($i + $j) . "/900")
                    ->setVoiture($voiture);

                $manager->persist($galerie);
            }
        }

        $manager->flush();
    }
}