<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\BookSearchType;
use App\Repository\BookRepository;
use App\Repository\GenreRepository;
use App\Search\BookSearchCriteria;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/books')]
final class BookController extends AbstractController
{
    private const int PER_PAGE = 10;

    #[Route('', name: 'app_book_index', methods: ['GET'])]
    public function index(
        Request $request,
        BookRepository $bookRepository,
        GenreRepository $genreRepository,
        #[MapQueryString] BookSearchCriteria $criteria = new BookSearchCriteria(),
    ): Response {
        // max(1, …): a tampered ?page=0 or ?page=-3 falls back to page 1
        $page = max(1, $request->query->getInt('page', 1));
        $paginator = $bookRepository->search($criteria, $page, self::PER_PAGE);

        return $this->render('book/index.html.twig', [
            'books'    => $paginator,
            'criteria' => $criteria,
            'genres'   => $genreRepository->findAll(),
            'page'     => $page,
            'lastPage' => max(1, (int) ceil($paginator->count() / self::PER_PAGE)),
        ]);
    }

    // Le EntityValueResolver charge le Book à partir de {id}, 404 automatique s'il n'existe pas
    #[Route('/{id}', name: 'app_book_show', requirements: ['id' => Requirement::DIGITS], methods: ['GET'])]
    public function show(Book $book): Response
    {
        return $this->render('book/show.html.twig', [
            'book' => $book,
        ]);
    }
}
