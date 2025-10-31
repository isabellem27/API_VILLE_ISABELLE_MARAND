<?php

namespace App\Controller;

use App\Entity\VillesFrance;
use App\Form\VillesFranceType;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\VillesFranceRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/villes_de_france')]
final class VillesFranceController extends AbstractController
{

    public function formatJson($villes)
    {
        $jsonResponse = [];
        foreach ($villes as $key => $value) {
            $jsonResponse[$key]['id'] =  $value->getId('id');
            $jsonResponse[$key]['departement'] =  $value->getTitle('departement');
            $jsonResponse[$key]['slug'] =  $value->getYear('slug');
            $jsonResponse[$key]['nom'] =  $value->getCast('nom');
            $jsonResponse[$key]['nomSimple'] =  $value->getPlot('nomSimple');
            $jsonResponse[$key]['nomReel'] =  $value->getSlug('nomReel');
            $jsonResponse[$key]['nomSoundex'] =  $value->getDirectors('nomSoundex');
            $jsonResponse[$key]['nomMetaphone'] =  $value->getWriters('nomMetaphone');
            $jsonResponse[$key]['codePostal'] =  $value->getRuntime('codePostal');
            $jsonResponse[$key]['commune'] =  $value->getGenres('commune');
            $jsonResponse[$key]['codeCommune'] =  $value->getGenres('codeCommune');
            $jsonResponse[$key]['arrondissement'] =  $value->getGenres('arrondissement');
            $jsonResponse[$key]['canton'] =  $value->getGenres('canton');
            $jsonResponse[$key]['amdi'] =  $value->getGenres('amdi');
            $jsonResponse[$key]['population2010'] =  $value->getGenres('population2010');
            $jsonResponse[$key]['population1999'] =  $value->getGenres('population1999');
            $jsonResponse[$key]['population2012'] =  $value->getGenres('population2012');
            $jsonResponse[$key]['densite2010'] =  $value->getGenres('densite2010');
            $jsonResponse[$key]['surface'] =  $value->getGenres('surface');
            $jsonResponse[$key]['longitudeDeg'] =  $value->getGenres('longitudeDeg');
            $jsonResponse[$key]['latitudeDeg'] =  $value->getGenres('latitudeDeg');
            $jsonResponse[$key]['longitudeGrd'] =  $value->getGenres('longitudeGrd');
            $jsonResponse[$key]['latitudeGrd'] =  $value->getGenres('latitudeGrd');
            $jsonResponse[$key]['longitudeDms'] =  $value->getGenres('longitudeDms');
            $jsonResponse[$key]['latitudeDms'] =  $value->getGenres('latitudeDms');
            $jsonResponse[$key]['zmin'] =  $value->getGenres('zmin');
            $jsonResponse[$key]['zmax'] =  $value->getGenres('zmax');
        }
        return $jsonResponse;
    }

    #[Route(name: 'app_villes_france_index', methods: ['GET'])]
    public function index(VillesFranceRepository $villesFranceRepository): Response
    {
        return $this->render('villes_france/index.html.twig', [
            'villes_frances' => $villesFranceRepository->findAll(),
        ]);
    }

    #[Route('/ville', name: 'app_villes_france_findbyville', methods: ['GET', 'POST'])]
    public function findByVille(VillesFranceRepository $villesFranceRepository): JsonResponse
    {
        $nomVille = $_GET['ville'];
        $villes = $villesFranceRepository->findLike('nomReel', $nomVille);

        return new JsonResponse($this->formatJson($villes));
    }

    #[Route('/code', name: 'app_villes_france_findbycp', methods: ['GET', 'POST'])]
    public function findByCP(VillesFranceRepository $villesFranceRepository): JsonResponse
    {
        $cpVille = $_GET['code'];
        $villes = $villesFranceRepository->findBy(['codePostal'=> $cpVille]);
        
        return new JsonResponse($this->formatJson($villes));
    }

    #[Route('/departement', name: 'app_villes_france_findbydept', methods: ['GET', 'POST'])]
    public function findByDept(VillesFranceRepository $villesFranceRepository): JsonResponse
    {
        $deptVille = $_GET['departement'];
        $villes = $villesFranceRepository->findLikeRight('codePostal', $deptVille);
        
        return new JsonResponse($this->formatJson($villes));
    }


    #[Route('/new', name: 'app_villes_france_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $villesFrance = new VillesFrance();
        $form = $this->createForm(VillesFranceType::class, $villesFrance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($villesFrance);
            $entityManager->flush();

            return $this->redirectToRoute('app_villes_france_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('villes_france/new.html.twig', [
            'villes_france' => $villesFrance,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_villes_france_show', methods: ['GET'])]
    public function show(VillesFrance $villesFrance): Response
    {
        return $this->render('villes_france/show.html.twig', [
            'villes_france' => $villesFrance,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_villes_france_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, VillesFrance $villesFrance, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(VillesFranceType::class, $villesFrance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_villes_france_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('villes_france/edit.html.twig', [
            'villes_france' => $villesFrance,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_villes_france_delete', methods: ['POST'])]
    public function delete(Request $request, VillesFrance $villesFrance, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$villesFrance->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($villesFrance);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_villes_france_index', [], Response::HTTP_SEE_OTHER);
    }

    

}
