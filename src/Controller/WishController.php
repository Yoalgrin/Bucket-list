<?php

namespace App\Controller;

use App\Entity\Wish;
use App\Form\WishType;
use App\Repository\WishRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class WishController extends AbstractController
{
    #[Route('/wishes', name: 'app_wish_list_first', methods: ['GET'])]
    #[Route('/wishes/page/{page<\d+>}', name: 'app_wish_list', methods: ['GET'])]
    public function list(WishRepository $wishRepository, int $page = 1): Response
    {
        $perPage = 10;

        // Critères : uniquement publiés
        $criteria = ['isPublished' => true];

        // Total pour calculer le nombre de pages
        $total = $wishRepository->count($criteria);
        $totalPages = max(1, (int)ceil($total / $perPage));

        // Sécurité : on borne la page
        if ($page < 1) { $page = 1; }
        if ($page > $totalPages) { $page = $totalPages; }

        // Récup des éléments paginés
        $wishes = $wishRepository->findBy(
            $criteria,
            ['dateCreated' => 'DESC'],
            $perPage,
            ($page - 1) * $perPage
        );

        return $this->render('wish/list.html.twig', [
            'wishes'     => $wishes,
            'page'       => $page,
            'perPage'    => $perPage,
            'total'      => $total,
            'totalPages' => $totalPages,
        ]);
    }

    #[Route('/wishes/{id<\d+>}/detail', name: 'app_wish_detail', methods: ['GET'])]
    public function detail(int $id, WishRepository $repo): Response
    {
        $wish = $repo->find($id);
        if (!$wish) {
            throw $this->createNotFoundException('Wish not found');
        }

        return $this->render('wish/detail.html.twig', ['wish' => $wish]);
    }

    #[Route('/wishes/create', name: 'app_wish_create', methods: ['GET','POST'])]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $wish = new Wish();
        $form = $this->createForm(WishType::class, $wish);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $wish->setAuthor($wish->getAuthor() ?: 'Gabriel');
            $wish->setIsPublished($wish->isPublished() ?? true); //défaut = true
            $em->persist($wish); //fabrique la requête.
            $em->flush(); //déclenche/exécute la requete.

            $this->addFlash('success', 'A wish is added !');

            return $this->redirectToRoute('app_wish_detail', ['id' => $wish->getId()]);
        }

        return $this->render('wish/create.html.twig', [
            'wish_form' => $form->createView(),
        ]);
    }
    #[Route('/wishes/{id<\d+>}/edit', name: 'app_wish_edit', methods: ['GET','POST'])]
    public function edit(Request $request, Wish $wish, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(\App\Form\WishType::class, $wish);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush(); // PreUpdate mettra dateUpdated à jour
            $this->addFlash('success', 'Idea successfully updated!');
            return $this->redirectToRoute('app_wish_detail', ['id' => $wish->getId()]);
        }

        // même template que "create"
        return $this->render('wish/create.html.twig', [
            'wish_form' => $form->createView(),
        ]);
    }
    #[Route('/wishes/{id<\d+>}/delete', name: 'app_wish_delete', methods: ['POST'])]
    public function delete(Request $request, Wish $wish, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$wish->getId(), $request->request->get('_token'))) {
            $em->remove($wish);
            $em->flush();
            $this->addFlash('success', 'Idea successfully deleted!');
        }else{
            $this->addFlash('danger', 'You can not delete!');
        }
        return $this->redirectToRoute('app_wish_list_first');
    }

}
