<?php

namespace Modules\Shop\App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Modules\Shop\App\Models\ShopCategory;

class CategoriesOnIndex extends Component
{
    public function render(): View
    {
        $categories = ShopCategory::query()
            ->where('show_on_index_page', true)
            ->whereNull('parent_id')
            ->with(['products', 'children.products', 'children.children.products'])
            ->orderBy('sort')
            ->get();

        return view('shop::components.categories-on-index', [
            'categories' => $categories,
        ]);
    }
}
