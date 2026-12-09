<?php

namespace App\Controller;

use App\Entity\Author;
use App\Repository\AuthorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/authors')]
final class AuthorController extends AbstractController
{
    #[Route('', name: 'app_author_index', methods: ['GET'])]
    public function index(AuthorRepository $authorRepository): Response
    {
        return $this->render('author/index.html.twig', [
            //'authors' => $authorRepository->findAll(),
            'authors' => $authorRepository->findWithAllBooks(),
        ]);
    }

    #[Route('/{id}', name: 'app_author_show', methods: ['GET'])]
    public function show(Author $author): Response
    {
        dump((new Author())->getBooks(), $author->getBooks());
        return $this->render('author/show.html.twig', [
            'author' => $author,
        ]);
    }

/*    #[Route('/{id}', name: 'app_author_show')]
    public function show(int $id, AuthorRepository $authorRepository): Response
    {
        $author = $authorRepository->find($id);
        if (!$author) {
            throw $this->createNotFoundException();
        }
        // ...
    }*/
}
