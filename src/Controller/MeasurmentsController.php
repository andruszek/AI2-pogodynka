<?php

namespace App\Controller;

use App\Entity\Measurments;
use App\Form\MeasurmentsType;
use App\Repository\MeasurmentsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/measurments')]
final class MeasurmentsController extends AbstractController
{
    #[Route(name: 'app_measurments_index', methods: ['GET'])]
    #[IsGranted('ROLE_MEASURMENTS_INDEX')]
    public function index(MeasurmentsRepository $measurmentsRepository): Response
    {
        return $this->render('measurments/index.html.twig', [
            'measurments' => $measurmentsRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_measurments_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_MEASURMENTS_NEW')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $measurment = new Measurments();
        $form = $this->createForm(MeasurmentsType::class, $measurment, ['validation_groups'=>'new']);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($measurment);
            $entityManager->flush();

            return $this->redirectToRoute('app_measurments_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('measurments/new.html.twig', [
            'measurment' => $measurment,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_measurments_show', methods: ['GET'])]
    #[IsGranted('ROLE_MEASURMENTS_SHOW')]
    public function show(Measurments $measurment): Response
    {
        return $this->render('measurments/show.html.twig', [
            'measurment' => $measurment,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_measurments_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_MEASURMENTS_EDIT')]
    public function edit(Request $request, Measurments $measurment, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MeasurmentsType::class, $measurment, ['validation_groups'=>'edit']);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_measurments_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('measurments/edit.html.twig', [
            'measurment' => $measurment,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_measurments_delete', methods: ['POST'])]
    #[IsGranted('ROLE_MEASURMENTS_DELETE')]
    public function delete(Request $request, Measurments $measurment, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$measurment->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($measurment);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_measurments_index', [], Response::HTTP_SEE_OTHER);
    }
}
