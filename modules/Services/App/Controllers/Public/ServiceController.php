<?php

namespace Modules\Services\App\Controllers\Public;

use Galtsevt\LaravelSeo\App\Facades\Seo;
use Modules\Services\App\Models\CategoryService;
use Modules\Services\App\Models\Service;

class ServiceController extends \App\Http\Controllers\Controller
{
    public function __construct()
    {
        Seo::breadcrumbs()->add(settings('name', 'services', 'Услуги'), route('services.index'));
    }

    public function index(): \Illuminate\Http\Response
    {
        Seo::metaData()->setTitle(settings('name', 'services', 'Услуги'));

        return response()->view('services::index', [
            'services' => Service::query()
                ->whereNull('category_id')
                ->orderBy('sort')
                ->orderBy('id', 'DESC')
                ->paginate(settings('per_page', default: 10)),
            'categories' => CategoryService::query()
                ->orderBy('sort')
                ->orderBy('id', 'DESC')
                ->get()
        ]);
    }

    public function show(string $category, string $service = null): \Illuminate\Http\Response
    {
        if (!$service) {
            $service = $category;
            $category = null;
        }
        
        $serviceModel = Service::query()->where('alias', $service)->firstOrFail();

        if($category) {
            $categoryModel = CategoryService::query()->where('alias', $category)->firstOrFail();
            Seo::breadcrumbs()->add($categoryModel['name'], route('services.category', $categoryModel['alias']));
        }

        Seo::breadcrumbs()->add($serviceModel->name, route('services.index'));
        Seo::metaData()->prepare($serviceModel)->setTitle($serviceModel['name']);

        return response()->view('services::show', [
            'service' => $serviceModel,
        ]);
    }
}
