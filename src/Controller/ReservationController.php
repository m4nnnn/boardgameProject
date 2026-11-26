<?php

namespace App\Controller;

use App\Entity\GameNight;
use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ReservationController extends AbstractController
{
    #[Route('/reservation/book/{id}', name: 'app_reservation_book', methods: ['POST'])]
    public function book(
        GameNight $gameNight,
        Request $request,
        ReservationRepository $reservationRepository,
        EntityManagerInterface $entityManager
    ): Response {
        if (!$this->isCsrfTokenValid('book' . $gameNight->getId(), $request->getPayload()->getString('_token'))) {
            $this->addFlash('danger', 'Jeton de sécurité invalide.');
            return $this->redirectToRoute('app_catalog_show', ['id' => $gameNight->getGame()->getId()]);
        }

        $user = $this->getUser();

        $existingReservation = $reservationRepository->findOneBy([
            'user' => $user,
            'gameNight' => $gameNight,
        ]);

        if ($existingReservation) {
            $this->addFlash('warning', 'Vous êtes déjà inscrit à cette soirée.');
            return $this->redirectToRoute('app_game_show', ['id' => $gameNight->getGame()->getId()]);
        }

        if (count($gameNight->getReservations()) >= $gameNight->getMaxParticipants()) {
            $this->addFlash('danger', 'Cette soirée est déjà complète.');
            return $this->redirectToRoute('app_game_show', ['id' => $gameNight->getGame()->getId()]);
        }

        $reservation = new Reservation();
        $reservation->setUser($user);
        $reservation->setGameNight($gameNight);

        if (method_exists($reservation, 'setCreatedAt')) {
            $reservation->setCreatedAt(new \DateTimeImmutable());
        }

        $entityManager->persist($reservation);
        $entityManager->flush();

        $this->addFlash('success', 'Votre réservation a bien été enregistrée !');

        return $this->redirectToRoute('app_game_show', ['id' => $gameNight->getGame()->getId()]);
    }

    #[Route('/mes-reservations', name: 'app_my_reservations', methods: ['GET'])]
    public function myReservations(ReservationRepository $reservationRepository): Response
    {
        $reservations = $reservationRepository->findBy(
            ['user' => $this->getUser()],
            ['id' => 'DESC']
        );

        return $this->render('reservation/index.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    #[Route('/reservation/cancel/{id}', name: 'app_reservation_cancel', methods: ['POST'])]
    public function cancel(
        Reservation $reservation,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        if ($reservation->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas annuler cette réservation.');
        }

        if ($this->isCsrfTokenValid('cancel' . $reservation->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($reservation);
            $entityManager->flush();
            $this->addFlash('success', 'Votre réservation a été annulée.');
        }

        return $this->redirectToRoute('app_my_reservations');
    }
}