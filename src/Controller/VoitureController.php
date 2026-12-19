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
use Symfony\Component\Security\Http\Attribute\IsGranted;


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
     * Ajout d'une voiture (réservé à l'admin) avec   #[IsGranted('ROLE_ADMIN')]
     * 
     * @param Request $request
     * @param EntityManagerInterface $manager
     * @param SluggerInterface $slugger
     * @return Response
     */
    #[Route('/voitures/nouvelle', name: 'voitures_create')]
    #[IsGranted('ROLE_ADMIN')]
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
    /**
     * Modification d'une voiture (réservé à l'admin).
     * Doit rester AVANT la route show.
     */
    #[Route('/voitures/{id}/modifier', name: 'voitures_edit', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Voiture $voiture, Request $request, EntityManagerInterface $manager, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(VoitureType::class, $voiture, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // nouvelle couverture ? sinon on garde l'ancienne
            $cover = $form->get('imageCoverFile')->getData();
            if ($cover) {
                $this->removeFile($voiture->getImageCover());
                $voiture->setImageCover($this->upload($cover, $slugger));
            }

            foreach ($form->get('galeries') as $entry) {
                $galerie = $entry->getData();
                $file = $entry->get('file')->getData();
                if ($file) {
                    $this->removeFile($galerie->getPath());
                    $galerie->setPath($this->upload($file, $slugger));
                }
                $galerie->setVoiture($voiture);
                $manager->persist($galerie);
            }

            $manager->flush();

            $this->addFlash('warning', "La voiture <strong>" . $voiture->getMarque() . " " . $voiture->getModele() . "</strong> a bien été modifiée");

            return $this->redirectToRoute('voitures_show', ['id' => $voiture->getId()]);
        }

        return $this->render('voiture/new.html.twig', [
            'myForm' => $form->createView(),
            'voiture' => $voiture,
        ]);
    }

    /**
     * Suppression (POST + jeton CSRF, réservé à l'admin).
     */
    #[Route('/voitures/{id}/supprimer', name: 'voitures_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Voiture $voiture, Request $request, EntityManagerInterface $manager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $voiture->getId(), (string) $request->request->get('_token'))) {
            $this->removeFile($voiture->getImageCover());
            foreach ($voiture->getGaleries() as $galerie) {
                $this->removeFile($galerie->getPath());
            }
            $manager->remove($voiture);
            $manager->flush();

            $this->addFlash('success', "La voiture a bien été supprimée");
        }

        return $this->redirectToRoute('voitures_index');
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

    /**
     * Supprime un fichier uploadé (ignore les liens externes comme picsum).
     */
    private function removeFile(?string $path): void
    {
        if ($path && str_starts_with($path, '/uploads/voitures/')) {
            $full = $this->getParameter('kernel.project_dir') . '/public' . $path;
            if (is_file($full)) {
                unlink($full);
            }
        }
    }
}