<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Form\VoitureType;
use App\Repository\VoitureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;


final class VoitureController extends AbstractController
{   

    #[Route('/voitures', name: 'voitures_index')]
    public function index(VoitureRepository $repo): Response
    {
        $voitures = $repo->findBy([], ['id' => 'DESC']);

        return $this->render('voiture/index.html.twig', [
            'voitures' => $voitures,
        ]);
    }

    /**
     * Une fonction qui va crée une requête
     * Utilisé EntityManagerInterface pour intéragir avec la bdd
     * et SluggerInterface pour transformer une chaîne de texte en slug d'url
     * et renvoie une réponse
     * 
     * @param Request $request
     * @param EntityManagerInterface $manager
     * @param SluggerInterface $slugger
     * @return Response
     */
    #[Route('/voitures/nouvelle', name: 'voitures_create')]
    public function create(Request $request, EntityManagerInterface $manager, SluggerInterface $slugger): Response
    {
        $voiture = new Voiture();
        $form = $this->createForm(VoitureType::class, $voiture);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $voiture->setImageCover(
                $this->upload($form->get('imageCoverFile')->getData(), $slugger)
            );

            foreach ($form->get('galeries') as $entry) {
                $galerie = $entry->getData();
                $galerie->setPath($this->upload($entry->get('file')->getData(), $slugger));
                $galerie->setVoiture($voiture);
                $manager->persist($galerie);
            }

            $manager->persist($voiture);
            $manager->flush();

            $this->addFlash(
                'success',
                "La voiture <strong>" . $voiture->getMarque() . " " . $voiture->getModele() . "</strong> a bien été enregistrée"
            );

            return $this->redirectToRoute('voitures_show', [
                'id' => $voiture->getId()
            ]);
        }

        return $this->render('voiture/new.html.twig', [
            'myForm' => $form->createView()
        ]);
    }
    
    #[Route('/voitures/{id}', name: 'voitures_show', requirements: ['id' => '\d+'])]
    public function show(Voiture $voiture): Response
    {
        return $this->render('voiture/show.html.twig', [
            'voiture' => $voiture,
        ]);
    }

    /**
     * une fonction qui gérer l'importation de fichier
     * UploaderFile permet récupérer un fichier envoyer par formulaire et guessExtension (devine l'extension)et move déplace dans un dossier
     * SluggerInterface nettoie et formate le texte dans une url notamment accent et orthographe spécieux qui casserais
     * et renvoir un texte
     * @param UploadedFile $file
     * @param SluggerInterface $slugger
     * @return string
     */
    private function upload(UploadedFile $file, SluggerInterface $slugger): string
    {
        $base = $slugger->slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $name = $base . '-' . uniqid() . '.' . $file->guessExtension();
        $file->move($this->getParameter('kernel.project_dir') . '/public/uploads/voitures', $name);

        return '/uploads/voitures/' . $name;
    }
}