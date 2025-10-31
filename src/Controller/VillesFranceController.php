<?php

namespace App\Controller;

use App\Entity\VillesFrance;
use App\Form\VillesFranceType;
use App\Repository\VillesFranceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/villes_de_france')]
final class VillesFranceController extends AbstractController
{
    #[Route(name: 'app_villes_france_index', methods: ['GET'])]
    public function index(VillesFranceRepository $villesFranceRepository): Response
    {
        return $this->render('villes_france/index.html.twig', [
            'villes_frances' => $villesFranceRepository->findAll(),
        ]);
    }

    #[Route('/', name: 'app_villes_france_findbyville', methods: ['GET', 'POST'])]
    public function findByVille(VillesFranceRepository $villesFranceRepository)
    {
        $nomVille = $_GET['ville'];
        $villes = $villesFranceRepository->findLike('nom_reel', $nomVille);
        dd($villes);
    }

    #[Route('/', name: 'app_villes_france_findbycp', methods: ['GET', 'POST'])]
    public function findByCP(VillesFranceRepository $villesFranceRepository)
    {
        $cpVille = $_GET['code'];
        $villes = $villesFranceRepository->findBy(['code_postal'=> $cpVille]);
        dd($villes);
    }

    #[Route('/', name: 'app_villes_france_findbydept', methods: ['GET', 'POST'])]
    public function findByDept(VillesFranceRepository $villesFranceRepository)
    {
        $deptVille = $_GET['departement'];
        $villes = $villesFranceRepository->findLikeRight('code_postal', $deptVille);
        dd($villes);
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
