<?php

namespace App\Controller;

use App\Entity\Profil;
use App\Form\ProfilType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProfilController extends AbstractController
{
    #[Route('/form', name: 'contact')]
    public function formulaire(Request $request, EntityManagerInterface $em): Response
    {
        $profil = new Profil();
        $form = $this->createForm(ProfilType::class, $profil);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $profil->setDateInscription(new \DateTimeImmutable());
            $em->persist($profil);
            $em->flush();

            return $this->redirectToRoute('app_form');
        }

        return $this->render('profil/form.html.twig', [
            'formProfil' => $form->createView(),
        ]);
    }
}