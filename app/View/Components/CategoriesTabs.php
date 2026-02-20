<?php

namespace App\View\Components;

use App\Models\Categories;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CategoriesTabs extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        // $this->categories =
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $categories = Categories::limit(5)->get();
        return view('components.categories-tabs', compact('categories'));
    }
}
