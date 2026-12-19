# Projet Fictif Auto Solution 
<p align="center">
  <img src="docs/designsite-ezgif.com-video-to-gif-converter.gif" width="50%" alt="Design du Site" />
  <img src="docs/lesAsserts-ezgif.com-video-to-gif-converter.gif" width="38%" alt="Démonstration des Asserts" />
</p>

# Création Site Symfo
crée le projet web avec : symfony new garage --version="7.4.*" --webapp<br>
cd garage et code . pour entrer dans le bon fichier de code<br>

# Mes Installations
composer require symfony/webpack-encore-bundle symfony/ux-turbo symfony/stimulus-bundle<br>
npm install<br>
npm install bootstrap@v5.3.9<br>
npm install bootstrap-icons --save-dev<br>
composer install<br>
composer require symfony/rate-limiter<br>
composer require --dev orm-fixtures fakerphp/faker<br>
composer require logger -> met à jour les fichiers composer.json et composer.lock, puis place le code dans le dossier vendor/<br>

mise a jour symfo 7.4 -> composer update "symfony/*" --with-all-dependencies<br>

# Commande GIT
git init (initialisé)<br>
git branch -M main (mettre sur la branche principale)<br>
git remote add origin lien du dépot.git<br>
git pull origin main --allow-unrelated-histories (MAJ récupérer en local pour la license et le readme)<br>

# BDD crée avec Symfo
(avant dans .env donnée root et le nom projet et là en mysql -> DATABASE_URL="mysql://root:@127.0.0.1:3306/garage?serverVersion=8.0.32&charset=utf8mb4" )<br>

php bin/console doctrine:database:create -> (ensuite pour crée la bdd)<br>

mettre sur shéma où papier l'idée des tables et champs<br>
![Schéma des tables et champs](./docs/shemaBdd.png)<br>

## Entity : création de champs et tables de données

![commande Entity](./docs/makeEntity.png)<br>

php bin/console make:entity Voiture -> crée la table voiture avec un fichier entity Voiture.php et un répository pour VoitureRepository<br>

![dossier crée avec Entity](./docs/dossierCreaEntity.png)<br>
repository : C'est la classe chargée de faire les recherches et requêtes en base de données pour l'entité<br>

entity : C'est la représentation d'une voiture en code PHP.<br>

!!! Jamais mettre id dans les champs car symfo le met automatiquement<br>

## Créations des champs
php bin/console make:entity Voiture<br>
![champs entity](./docs/champsEntity.png)<br>
![champs entity2](./docs/commandeEntity.png)<br>
### Voiture
* `id` (integer, clé primaire auto)
* `marque` (string)
* `modele` (string)
* `imageCover` (string)
* `km` (integer)
* `prix` (integer)
* `nbProprietaires` (integer)
* `cylindre` (integer)
* `puissance` (integer)
* `carburant` (string)
* `anneeCirculation` (integer)
* `transmission` (string)
* `description` (text)
* `options` (text)

### Galerie
* `id` (integer, clé primaire auto)
* `path` (string)
* `voiture` (relation ManyToOne vers Voiture -> colonne `voiture_id`)
## Complètion avec la commande précédente
![champs entity2](./docs/infoEntity.png)<br>

## Créations de relation entre 2 tables

![relation bdd](./docs/relationBdd.png)<br>

orphanRemoval -> permet de supprimer les voitures avec les images lier avec YES si c'était no, on supprime une voiture mais les images resterais et pour des images lier à une voitures sa serait pas utile laissé les images <br>

## Importé les champs crée et exporté dans mysql
php bin/console make:migration -> Génère une migration<br>
![migration bdd](./docs/importBdd.png)<br>
php bin/console doctrine:migrations:migrate -> importe dans mysql<br>
![migration bdd](./docs/exportBddResult.png)<br>
## Vérifier que nôtre shéma de base de donnée en symfo est valide où non
php bin/console doctrine:schema:validate<br>
![status bdd](./docs/statusBdd.png)<br>

## Bug table lié avec MyIsam -> InnoDB
Vu que ma table Galerie pour lié avec table voiture à une clé étrangère sous le moteur MyIsam ça marche pas j'ai du changer en InnoDB
![InnoDB bdd](./docs/MoteurInnodb.png)<br>

## Crée les pages
### controller
php bin/console make:controller HomeController <br>
on crée un controller qui sera pour les router avec les chemins et il y aura automatiquement une template avec une view attribuer<br>
![controller](./docs/controller.png)<br>

## Les fausses données
composer require --dev orm-fixtures -> pour installer le bundle pour les fixtures <br>

Puis on va crée un dossier Datafixtures et aussi générer des données aléatoires<br>

composer require fakerphp/faker --dev<br>

permettre d'exporté des fausses données aléatoires dans mysql<br>
php bin/console doctrine:fixtures:load<br>
![fixtures load](./docs/fixtureslLoad.png)<br>

## Crée les formulaires 
php bin/console make:form VoitureType Voiture <br>
Permet de crée un formulaire simple préfait <br>
Il lit l'entité crée et lie déjà les champs avant de complété<br>
![formulaire init](./docs/baseFrm.png)<br>

Pour les formulaires, on a les twig form<br>
form_start/form_end début où fin d'un formulaire<br>
form_widget(RegistartionForm) permet d'afficher le code HTML d'un formulaire<br>

## Ajouter les contraintes (Assert) pour vérifier l'entrer de champs
on ajoute à l'entité concerné : use Symfony\Component\Validator\Constraints as Assert;<br>
![assert](./docs/assert.png)<br>

## Les données du formulaire
ici un exemple de comment on met les informations dans nôtre formulaire crée:
![FormulaireType](./docs/formulaireType.png)<br>

## Changer dans formulaire lien par fichier
On va utiliser FileType::class aux lieux de UrlType::class<br>
On va aussi pouvoir dire quel fichier autorisé avec mimeTypes:<br>
![FileType](./docs/filetype.png)<br>

## Les labels formulaire
Quand on mentionne pas label dans formulaire Symfony prend par défaut l'information du label du champs concerné<br>
Quand on impose un label ça affichera le texte mis par défaut
![code label defaut](./docs/codelabel.png)<br>
![label defaut](./docs/labelfrm.png)<br>
![label transmission](./docs/transmission.png)<br>

# La gestion de sécurité
composer require symfony/security-bundle -> permet connexion, déconnexion, hashage de mot de passe et des méthode is_granted() pour les pages<br>

composer require symfony/http-client ->vérifie que un mot de passe à pas fuité sur internet<br>

composer require symfony/validator -> lit les assert et est déjà installer avec les formulaires<br>

## crée une nouvel entité user
php bin/console make:entity User

Si tu fais une erreur tu peux supprimer avec...<br>
del src\Entity\User.php<br>
del src\Repository\UserRepository.php<br>
vérifier la migration : dir migrations<br>
![User Entity](./docs/userentity.png)<br>

php bin/console make:form RegistrationType User -> permet crée le formulaire inscription <br>

php bin/console make:controller AccountController -> pour crée un contrôleur pour les comptes<br>

public function __construct(private UserPasswordHasherInterface $hasher)
{}<b>

c'est la version simplifier de : private UserPasswordHasherInterface $hasher;

public function __construct(UserPasswordHasherInterface $hasher)
{
    $this->hasher = $hasher;
}<br>

permet de vérifier mes routes : php bin/console debug:router <br>

On ajoute la table user dans la bdd 
![table user](./docs/bdduser.png)<br>

crée une nouvelle page pour l'inscription : New-Item -ItemType File templates\account\registration.html.twig<br>

