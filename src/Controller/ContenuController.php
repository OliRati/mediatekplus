<?php

namespace App\Controller;

use App\Entity\Contenu;
use App\Form\ContenuType;
use App\Repository\ContenuRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ContenuController extends AbstractController
{
    #[Route('/contenus', name: 'app_contenu')]
    public function index(ContenuRepository $contenuRepository): Response
    {
        $contenus = $contenuRepository->findAll();
        return $this->render('contenu/index.html.twig', [
            'contenus' => $contenus
        ]);
    }

    #[Route('/contenus/new', name: 'new_contenu')]
    public function new(Request $request, EntityManagerInterface $em)
    {
        $contenu = new Contenu();
        $form = $this->createForm(ContenuType::class, $contenu);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($contenu);
            $em->flush();
            return $this->redirectToRoute('app_contenu');
        }

        return $this->render('contenu/new.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/contenus/{id}/edit', name: 'edit_contenu')]
    public function edit(Request $request, EntityManagerInterface $em, Contenu $contenu)
    {
        $form = $this->createForm(ContenuType::class, $contenu);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($contenu);
            $em->flush();
            return $this->redirectToRoute('app_contenu');
        }

        return $this->render('contenu/edit.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('contenus/{id}/delete', name: 'del_contenu')]
    public function delete( Request $request, EntityManagerInterface $em, Contenu $contenu)
    {
        $em->remove($contenu);
        $em->flush();

        return $this->redirectToRoute('app_contenu');
    }

    #[Route('/contenus/{id}', name: 'show_contenu')]
    public function show(Contenu $contenu): Response
    {
        return $this->render('contenu/show.html.twig', [
            'contenu' => $contenu
        ]);
    }

    #[Route('/contenusByCategorie', 'cat_contenu')]
    public function contenusByCategorie()
    {
        return $this->render('contenu/show.html.twig', [
            'contenu' => $contenu
        ]);
    }
}
