<?php

namespace Modules\Services\App\Controllers\Public;

use App\Http\Controllers\Controller;
use Galtsevt\LaravelSeo\App\Facades\Seo;
use Illuminate\Http\Response;
use Modules\Services\App\Models\CategoryService;
use Modules\Services\App\Models\Service;

class CategoryServiceController extends Controller
{
    public function __construct()
    {
        Seo::breadcrumbs()->add(settings('name', 'services', 'Услуги'), route('services.index'));
    }

    /**
     * Категория услуги
     *
     * @param string $category
     *
     * @return Response
     */
    public function category(string $category): Response
    {
        $categoryService = CategoryService::query()->where('alias', $category)->firstOrFail();

        Seo::metaData()->setTitle(settings(key: 'name', group: 'services', default: $categoryService['name']));
        Seo::breadcrumbs()->add($categoryService['name'], route('services.category', $categoryService['alias']));

        return response()->view(view: 'services::category', data: [
            'services' => Service::query()
                ->where('category_id', $categoryService['id'])
                ->orderBy('sort')
                ->orderBy('id', 'DESC')
                ->paginate(settings(key: 'per_page', default: 10)),
            'category' => $categoryService
        ]);
    }
}
