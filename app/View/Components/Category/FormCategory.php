<?php

namespace App\View\Components\Category;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormCategory extends Component
{
    public $category, $category_name, $image, $action;

    public function __construct($category = null)
    {
        $this->action = route('data-category.store');
        $this->category = $category;
        if ($category){
            $this->action = route('data-category.update',$category->slug);
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.category.form-category');
    }
}
