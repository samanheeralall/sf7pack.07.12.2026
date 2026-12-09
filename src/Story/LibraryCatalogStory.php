<?php

namespace App\Story;

use App\Factory\BookFactory;
use App\Factory\GenreFactory;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

#[AsFixture('catalog')]
final class LibraryCatalogStory extends Story
{
    public function build(): void
    {
        $books = require dirname(__DIR__, 2) . '/fixtures/book_fixtures.php';

        BookFactory::createMany(\count($books), static function (int $i) use ($books) {
            // Sauvegarder les genres avant unset
            $genres = $books[$i - 1]['genres'];

            // Supprimer les clés non mappées sur Book
            unset($books[$i - 1]['genres'], $books[$i - 1]['author']);

            return [
                // Spread toutes les propriétés du livre
                ...$books[$i - 1],

                // findOrCreate : crée le genre s'il n'existe pas, le retrouve sinon
                // → pas besoin de pré-créer les genres ni de map
                'genres' => array_map(
                    static fn(string $name) => GenreFactory::findOrCreate(['name' => $name]),
                    $genres,
                ),
            ];
        });

        // Genre orphelin : il existe, mais aucun livre ne pointe vers lui
        GenreFactory::createOne(['name' => 'Cookbooks']);
    }
}
