<?php

namespace App\Controller;

use App\Form\TextInputType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TextInputController extends AbstractController
{
    #[Route('/text/input', name: 'app_text_input')]
    public function index(Request $request): Response
    {
        $form = $this->createForm(TextInputType::class);

        //odczytanie od uzytkownika
        $form->handleRequest($request);

        $submittedText = null;

        //spr poprawnosci
        if ($form->isSubmitted() && $form->isValid()) {
            //pobranie wpisanego tekstu
            $submittedText = $form->get('text')->getData();
        }

        //przekanzanie danych do twig
        return $this->render('text_input/index.html.twig', [
            'form' => $form->createView(),
            'submittedText' => $submittedText,
        ]);
    }
}
