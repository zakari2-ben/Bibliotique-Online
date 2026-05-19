<?php

namespace App\Livewire;

use App\Models\Book;
use App\Models\Tag;
use Livewire\Component;
use Livewire\WithPagination;

class BookSearch extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';
    public $type = [];
    public $tags = [];
    public $sort = 'recent';

    // Reset pagination when any filter changes
    public function updated($propertyName)
    {
        if (in_array($propertyName, ['search', 'category', 'type', 'tags', 'sort'])) {
            $this->resetPage();
        }
    }

    public function resetFilters()
    {
        $this->reset(['search', 'category', 'type', 'tags', 'sort']);
        $this->resetPage();
    }

    public function render()
    {
        $query = Book::with('tags');

        // Text Search
        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('designation', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%')
                    ->orWhere('auteur', 'like', '%' . $this->search . '%');
            });
        }

        // Category Filter
        if (!empty($this->category)) {
            $query->where('categorie', $this->category);
        }

        // Type Filter
        if (!empty($this->type)) {
            $query->whereIn('type', $this->type);
        }

        // Tag Filter (Many-to-Many)
        if (!empty($this->tags)) {
            foreach ($this->tags as $tagId) {
                $query->whereHas('tags', function ($q) use ($tagId) {
                    $q->where('tags.id', $tagId);
                });
            }
        }

        // Sorting
        switch ($this->sort) {
            case 'date':
                $query->orderBy('annee', 'desc');
                break;
            case 'price':
                $query->orderBy('prix', 'asc');
                break;
            case 'titre':
                $query->orderBy('designation', 'asc');
                break;
            default:
                $query->latest();
        }

        $books = $query->paginate(10);

        // Fetch filter data
        $categories = Book::select('categorie')
            ->distinct()
            ->whereNotNull('categorie')
            ->where('categorie', '!=', '')
            ->orderBy('categorie', 'asc')
            ->pluck('categorie');

        $allTags = Tag::orderBy('name', 'asc')->get();

        return view('livewire.book-search', [
            'books' => $books,
            'categories' => $categories,
            'allTags' => $allTags,
        ]);
    }
}
