<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/app')]
final class DashboardController extends AbstractController
{
    #[Route('', name: 'app_dashboard')]
    public function index(): Response
    {
        return $this->render('dashboard/index.html.twig');
    }

    #[Route('/partie/nouvelle', name: 'app_game_new')]
    public function newGame(): Response
    {
        return $this->render('dashboard/game_new.html.twig');
    }

    #[Route('/partie/{id}/modifier', name: 'app_game_edit', requirements: ['id' => Requirement::DIGITS])]
    public function editGame(int $id): Response
    {
        return $this->render('dashboard/game_edit.html.twig', [
            'id' => $id,
        ]);
    }
}
