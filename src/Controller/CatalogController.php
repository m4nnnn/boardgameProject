<?php

namespace App\Controller;

use App\Entity\Game;
use App\Entity\Review;
use App\Form\ReviewType;
use App\Repository\GameRepository;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CatalogController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(GameRepository $gameRepository): Response
    {
        return $this->render('catalog/index.html.twig', [
            'games' => $gameRepository->findAll(),
        ]);
    }

    #[Route('/game/{id}', name: 'app_catalog_show', methods: ['GET', 'POST'])]
    public function show(
        Game $game,
        Request $request,
        ReviewRepository $reviewRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $review = new Review();
        $form = $this->createForm(ReviewType::class, $review);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->denyAccessUnlessGranted('ROLE_USER');

            $existingReview = $reviewRepository->findOneBy([
                'user' => $this->getUser(),
                'game' => $game,
            ]);

            if ($existingReview) {
                $this->addFlash('warning', 'Vous avez déjà publié un avis pour ce jeu.');
                return $this->redirectToRoute('app_catalog_show', ['id' => $game->getId()]);
            }

            $review->setUser($this->getUser());
            $review->setGame($game);

            if (method_exists($review, 'setCreatedAt')) {
                $review->setCreatedAt(new \DateTimeImmutable());
            }

            $entityManager->persist($review);
            $entityManager->flush();

            $this->addFlash('success', 'Merci ! Votre avis a bien été publié.');

            return $this->redirectToRoute('app_game_show', ['id' => $game->getId()]);
        }

        return $this->render('catalog/show.html.twig', [
            'game' => $game,
            'reviewForm' => $form,
        ]);
    }
}