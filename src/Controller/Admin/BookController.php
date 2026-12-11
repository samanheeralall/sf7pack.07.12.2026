<?php

namespace App\Controller\Admin;

use App\Entity\Book;
use App\Form\BookType;
use App\Repository\BookRepository;
use App\Security\Permission\BookPermission;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/books')]
class BookController extends AbstractController
{

    #[IsGranted('ROLE_LIBRARIAN')]
    #[Route('', name: 'app_admin_books', methods: ['GET'])]
    public function index(BookRepository $bookRepository): Response
    {
        return $this->render('admin/book/index.html.twig', [
            'books' => $bookRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_book_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_LIBRARIAN')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $book = new Book();

        $form = $this->createForm(BookType::class, $book, [
            'can_change_availability' => $this->isGranted(BookPermission::CHANGE_AVAILABILITY, $book),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $book->setAddedBy($this->getUser());
            $em->persist($book);
            $em->flush();

            $this->addFlash('success', 'Book created.');

            return $this->redirectToRoute('app_book_index');
        }

        return $this->render('admin/book/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_book_edit', methods: ['GET', 'POST'])]
    #[IsGranted(BookPermission::EDIT_DETAILS, subject: 'book')]
    public function edit(Request $request, Book $book, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(BookType::class, $book, [
            'can_change_availability' => $this->isGranted(BookPermission::CHANGE_AVAILABILITY, $book),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Entité déjà gérée par Doctrine : pas besoin de persist()
            $em->flush();

            $this->addFlash('success', 'Book updated.');

            return $this->redirectToRoute('app_book_index');
        }

        return $this->render('admin/book/edit.html.twig', [
            'form' => $form,
            'book' => $book,
        ]);
    }
}
