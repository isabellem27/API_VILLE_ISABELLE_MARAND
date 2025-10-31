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
            $jsonResponse[$key]['departement'] =  $value->getDepartement('departement');
            $jsonResponse[$key]['slug'] =  $value->getSlug('slug');
            $jsonResponse[$key]['nom'] =  $value->getNom('nom');
            $jsonResponse[$key]['nomSimple'] =  $value->getNomsimple('nomsimple');
            $jsonResponse[$key]['nomReel'] =  $value->getNomreel('nomreel');
            $jsonResponse[$key]['nomSoundex'] =  $value->getNomsoundex('nomsoundex');
            $jsonResponse[$key]['nomMetaphone'] =  $value->getNommetaphone('nommetaphone');
            $jsonResponse[$key]['codePostal'] =  $value->getCodepostal('codepostal');
            $jsonResponse[$key]['commune'] =  $value->getCommune('commune');
            $jsonResponse[$key]['codeCommune'] =  $value->getCodecommune('codecommune');
            $jsonResponse[$key]['arrondissement'] =  $value->getArrondissement('arrondissement');
            $jsonResponse[$key]['canton'] =  $value->getCanton('canton');
            $jsonResponse[$key]['amdi'] =  $value->getAmdi('amdi');
            $jsonResponse[$key]['population2010'] =  $value->getPopulation2010('population2010');
            $jsonResponse[$key]['population1999'] =  $value->getPopulation1999('population1999');
            $jsonResponse[$key]['population2012'] =  $value->getPopulation2012('population2012');
            $jsonResponse[$key]['densite2010'] =  $value->getDensite2010('densite2010');
            $jsonResponse[$key]['surface'] =  $value->getSurface('surface');
            $jsonResponse[$key]['longitudeDeg'] =  $value->getLongitudedeg('longitudedeg');
            $jsonResponse[$key]['latitudeDeg'] =  $value->getLatitudedeg('latitudedeg');
            $jsonResponse[$key]['longitudeGrd'] =  $value->getLongitudegrd('longitudegrd');
            $jsonResponse[$key]['latitudeGrd'] =  $value->getlatitudegrd('latitudegrd');
            $jsonResponse[$key]['longitudeDms'] =  $value->getLongitudegms('longitudedms');
            $jsonResponse[$key]['latitudeDms'] =  $value->getLatitudegms('latitudedms');
            $jsonResponse[$key]['zmin'] =  $value->getZmin('zmin');
            $jsonResponse[$key]['zmax'] =  $value->getZmax('zmax');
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
    public function findByVille(request $request, VillesFranceRepository $villesFranceRepository): JsonResponse
    {
        //$nomVille = $_GET['ville'];
        $nomVille =$request->query->get('ville');
        dd($nomVille);
        $villes = $villesFranceRepository->findLike('nomReel', $nomVille);
        dd($villes);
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


    #[Route('/new', name: 'app_villesfrance_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $villesFrance = new VillesFrance();
        $form = $this->createForm(VillesFranceType::class, $villesFrance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($villesFrance);
            $entityManager->flush();

            return $this->redirectToRoute('app_villesfrance_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('villesfrance/new.html.twig', [
            'villesfrance' => $villesFrance,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_villesfrance_show', methods: ['GET'])]
    public function show(VillesFrance $villesFrance): Response
    {
        return $this->render('villesfrance/show.html.twig', [
            'villes_france' => $villesFrance,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_villesfrance_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, VillesFrance $villesFrance, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(VillesFranceType::class, $villesFrance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_villesfrance_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('villesfrance/edit.html.twig', [
            'villes_france' => $villesFrance,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_villesfrance_delete', methods: ['POST'])]
    public function delete(Request $request, VillesFrance $villesFrance, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$villesFrance->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($villesFrance);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_villesfrance_index', [], Response::HTTP_SEE_OTHER);
    }

    

}
