<?php

namespace App\Controller;

use App\Entity\Movies;
use App\Form\MoviesType;
use App\Repository\MoviesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\PropertyInfo\Extractor\ReflectionExtractor;

#[Route('/movies')]
final class MoviesController extends AbstractController
{
    #[Route(name: 'app_movies_index', methods: ['GET'])]
    public function index(MoviesRepository $moviesRepository): Response
    {
        return $this->render('movies/index.html.twig', [
            'movies' => $moviesRepository->findAll(),
        ]);
    }

    #[Route('/filmbyyear', name: 'app_movies_filmbyyear', methods: ['GET', 'POST'])]
    public function filmByYear(Request $request, MoviesRepository $moviesRepository): Response
    {
        $clientYear = $_GET["year"];
        //$clientTitle = $_GET["title"];
        //$clientTitle = "%".$clientTitle."%";
        $films = $moviesRepository->findBy(["year" => $clientYear]);
        //$filmByTitle = $moviesRepository->createQueryBuilder('film')->andWhere("film.title LIKE :titre")->setParameter("titre",$clientTitle)->getQuery()->getResult();
        $serializer = new Serializer([new ArrayDenormalizer(), new DateTimeNormalizer(), new ObjectNormalizer(
            null,
            null,
            null,
            new ReflectionExtractor()
        ),], [new JsonEncoder(),]);
        //$json = $serializer->encode($films, 'json');
        $result = $serializer->serialize($films, 'json');
        //dd($films);
        return new Response($result);
        //return $this->redirectToRoute('app_movies_index', [], Response::HTTP_SEE_OTHER);
    }
    #[Route('/filmbytitle', name: 'app_movies_filmbytitle', methods: ['GET', 'POST'])]
    public function filmByTitle(Request $request, MoviesRepository $moviesRepository): Response
    {
        //$clientYear = $_GET["year"];
        $clientTitle = $_GET["title"];
        $clientTitle = "%" . $clientTitle . "%";
        //$films = $moviesRepository->findBy(["year" => $clientYear]);
        $filmByTitle = $moviesRepository->findLike($clientTitle, "title");
        $serializer = new Serializer([new ArrayDenormalizer(), new DateTimeNormalizer(), new ObjectNormalizer(
            null,
            null,
            null,
            new ReflectionExtractor()
        ),], [new JsonEncoder(),]);
        $json["result"] = $serializer->serialize($filmByTitle, 'json');
        //dd($films);
        return new JsonResponse($json);
        //return $this->redirectToRoute('app_movies_index', [], Response::HTTP_SEE_OTHER);
    }
    #[Route('/filmbycast', name: 'app_movies_filmbycast', methods: ['GET', 'POST'])]
    public function filmByCast(Request $request, MoviesRepository $moviesRepository): Response
    {
        //$clientYear = $_GET["year"];
        $clientCast = $_GET["cast"];
        $clientCast = "%" . $clientCast . "%";
        //$films = $moviesRepository->findBy(["year" => $clientYear]);
        $filmByTitle = $moviesRepository->findLike($clientCast, "cast");
        $serializer = new Serializer([new ArrayDenormalizer(), new DateTimeNormalizer(), new ObjectNormalizer(
            null,
            null,
            null,
            new ReflectionExtractor()
        ),], [new JsonEncoder(),]);
        $json["result"] = $serializer->serialize($filmByTitle, 'json');
        //dd($films);
        return new JsonResponse($json);
        //return $this->redirectToRoute('app_movies_index', [], Response::HTTP_SEE_OTHER);
    }
    #[Route('/new', name: 'app_movies_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $movie = new Movies();
        $form = $this->createForm(MoviesType::class, $movie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($movie);
            $entityManager->flush();

            return $this->redirectToRoute('app_movies_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movies/new.html.twig', [
            'movie' => $movie,
            'form' => $form,
        ]);
    }


    #[Route('/{id}', name: 'app_movies_show', methods: ['GET'])]
    public function show(Movies $movie): Response
    {
        return $this->render('movies/show.html.twig', [
            'movie' => $movie,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_movies_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Movies $movie, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MoviesType::class, $movie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_movies_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('movies/edit.html.twig', [
            'movie' => $movie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_movies_delete', methods: ['POST'])]
    public function delete(Request $request, Movies $movie, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $movie->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($movie);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_movies_index', [], Response::HTTP_SEE_OTHER);
    }
}
