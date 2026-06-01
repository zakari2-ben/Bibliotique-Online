<?php

namespace Tests\Browser;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class CreateBookTest extends DuskTestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    /**
     * Teste la creation reelle d'un livre par un administrateur.
     */
    public function test_admin_can_create_book(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $bookTitle = 'Le Petit Prince Dusk ' . now()->format('YmdHis');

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
}
