<?php

namespace App\Controller;

use App\Dto\ConferenceTalkDto;
use App\Entity\ConferenceTalk;
use App\Form\ConferenceTalkType;
use App\Repository\ConferenceTalkRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/conference-talk')]
final class ConferenceTalkController extends AbstractController
{
    #[Route(name: 'conference_talk_index', methods: ['GET'])]
    public function index(ConferenceTalkRepository $repo): Response
    {
        return $this->render('conference_talk/index.html.twig', [
            'conference_talks' => $repo->findAll(),
        ]);
    }

    #[Route('/new', name: 'conference_talk_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $em,
        ObjectMapperInterface $objectMapper,
    ): Response {
        $dto = new ConferenceTalkDto();
        $form = $this->createForm(ConferenceTalkType::class, $dto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $conferenceTalk = $objectMapper->map($dto, ConferenceTalk::class);

            $em->persist($conferenceTalk);
            $em->flush();

            return $this->redirectToRoute('conference_talk_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('conference_talk/new.html.twig', [
            'conference_talk' => $dto,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'conference_talk_show', methods: ['GET'])]
    public function show(ConferenceTalk $conferenceTalk): Response
    {
        return $this->render('conference_talk/show.html.twig', [
            'conference_talk' => $conferenceTalk,
        ]);
    }

    #[Route('/{id}/edit', name: 'conference_talk_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        ConferenceTalk $conferenceTalk,
        EntityManagerInterface $em,
        ObjectMapperInterface $objectMapper,
    ): Response {
        $dto = $objectMapper->map($conferenceTalk, ConferenceTalkDto::class);
        $form = $this->createForm(ConferenceTalkType::class, $dto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $objectMapper->map($dto, $conferenceTalk);
            $em->flush();

            return $this->redirectToRoute('conference_talk_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('conference_talk/edit.html.twig', [
            'conference_talk' => $conferenceTalk,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'conference_talk_delete', methods: ['POST'])]
    public function delete(Request $request, ConferenceTalk $conferenceTalk, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$conferenceTalk->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($conferenceTalk);
            $em->flush();
        }

        return $this->redirectToRoute('conference_talk_index', [], Response::HTTP_SEE_OTHER);
    }
}
