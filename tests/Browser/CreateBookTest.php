<?php

namespace Tests\Browser;

use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class CreateBookTest extends DuskTestCase
{
    /**
     * Teste la creation reelle d'un livre par un administrateur.
     */
    public function test_admin_can_create_book(): void
    {
        Book::query()
            ->where('designation', 'like', 'Le Petit Prince Dusk%')
            ->delete();

        $this->ensureBaselineBooksExist();

        $admin = User::query()->updateOrCreate(
            ['email' => 'dusk-admin@biblio.test'],
            [
                'name' => 'Dusk Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
        );

        $booksCountBeforeCreation = Book::count();
        $bookTitle = 'Le Petit Prince Dusk ' . now()->format('YmdHis') . '-' . uniqid();

        $this->browse(function (Browser $browser) use ($admin, $bookTitle) {
            $browser->loginAs($admin)
                ->visitRoute('book.create')
                ->assertRouteIs('book.create')
                ->type('@designation', $bookTitle)
                ->type('@auteur', 'Antoine de Saint-Exupery')
                ->type('@editeur', 'Gallimard')
                ->type('@annee', '1943')
                ->type('@prix', '15.50')
                ->select('@type', 'Texte')
                ->type('@categorie', 'Fable')
                ->type('@description', 'Un magnifique conte philosophique.')
                ->clickAndWaitForReload('@submit-button')
                ->assertRouteIs('book.index')
                ->assertPresent('@success-message')
                ->assertSee('Livre ajout')
                ->assertSee($bookTitle);
        });

        $this->assertSame($booksCountBeforeCreation + 1, Book::count());

        $this->assertDatabaseHas('books', [
            'designation' => $bookTitle,
            'auteur' => 'Antoine de Saint-Exupery',
            'editeur' => 'Gallimard',
            'annee' => '1943',
            'prix' => 15.50,
            'type' => 'Texte',
            'categorie' => 'Fable',
            'cover' => 'default-book.png',
        ]);
    }

    private function ensureBaselineBooksExist(): void
    {
        $missingBooksCount = max(0, 40 - Book::count());

        if ($missingBooksCount > 0) {
            Book::factory()->count($missingBooksCount)->create();
        }
    }
}
