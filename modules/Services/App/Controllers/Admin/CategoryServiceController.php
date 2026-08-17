<?php

namespace Modules\Services\App\Controllers\Admin;

use App\Http\Controllers\Controller;
use Galtsevt\LaravelSeo\App\Facades\Seo;
use Galtsevt\LaravelStorage\App\Models\Image;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Request;
use Inertia\Response;
use Modules\Services\App\Models\Service;
use Modules\Services\App\Requests\Category\StoreRequest;
use Modules\Services\App\Requests\Category\UpdateRequest;
use Modules\Services\App\Resources\CategoryServiceResource;
use Modules\Services\App\Resources\ServiceResource;
use Modules\Services\App\Services\CategoryService;
use Modules\Storage\App\Resources\ImageResource;

class CategoryServiceController extends Controller
{
    public function __construct()
    {
        Seo::breadcrumbs()->add(settings('name', 'services', 'Услуги'), route('admin.services.index'));
    }

    /**
     * Создание категории
     *
     * @return Response
     */
    public function create(): Response
    {
        Seo::metaData()->setTitle('Создание категории услуги');
        Seo::breadcrumbs()->add('Создать', route('admin.services.category.create'));

        $categoryService = new \Modules\Services\App\Models\CategoryService();

        return inertia('Modules/Services/Category/Edit', [
            'model' => get_class($categoryService),
            'images' => ImageResource::collection(Image::getFreeImages(model: $categoryService, group: 'editor')),
            'preview' => ($preview = Image::getFreeImages(model: $categoryService, group: 'preview')?->first()) ?
                new ImageResource($preview) : null,
        ]);
    }

    /**
     * Сохранение категории
     *
     * @param StoreRequest $request
     * @param CategoryService $categoryService
     *
     * @return CategoryServiceResource
     */
    public function store(StoreRequest $request, CategoryService $categoryService): CategoryServiceResource
    {
        return $categoryService->store($request);
    }

    /**
     * Просмотр категории
     *
     * @param \Modules\Services\App\Models\CategoryService $categoryService
     *
     * @return Response
     */
    public function edit(\Modules\Services\App\Models\CategoryService $categoryService): Response
    {
        Seo::metaData()->setTitle('Изменить ' . $categoryService['name']);
        Seo::breadcrumbs()->add('Изменить ' . $categoryService['name'], route('admin.services.category.edit', $categoryService['id']));

        $categoryService->load(['seo']);
        return inertia('Modules/Services/Category/Edit', [
            'categoryService' => new CategoryServiceResource($categoryService),
            'model' => get_class($categoryService),
            'images' => ImageResource::collection($categoryService->getImagesByGroup('editor')),
        ]);
    }

    /**
     * Обновление категории
     *
     * @param UpdateRequest $request
     * @param \Modules\Services\App\Models\CategoryService $categoryServiceModel
     * @param CategoryService $categoryService
     *
     * @return CategoryServiceResource
     */
    public function update(
        UpdateRequest $request,
        \Modules\Services\App\Models\CategoryService $categoryServiceModel,
        CategoryService $categoryService
    ): CategoryServiceResource
    {
        return $categoryService->update($request, $categoryServiceModel);
    }

    /**
     * Удаление категории
     *
     * @param \Modules\Services\App\Models\CategoryService $categoryService
     *
     * @return RedirectResponse
     */
    public function destroy(\Modules\Services\App\Models\CategoryService $categoryService): RedirectResponse
    {
        $categoryService->delete();
        return redirect()->route(route: 'admin.services.index');
    }

    /**
     * Просмотр категории и ее услуг
     *
     * @param \Modules\Services\App\Models\CategoryService $categoryService
     *
     * @return Response
     */
    public function show(\Modules\Services\App\Models\CategoryService $categoryService): Response
    {
        Seo::metaData()->setTitle(title: $categoryService['name']);
        Seo::breadcrumbs()->add('Категория ' . $categoryService['name'], route('admin.services.category.show', $categoryService['id']));

        return inertia('Modules/Services/Category/Show', [
            'filters' => Request::all( 'search', 'active'),
            'services' => ServiceResource::collection(
                Service::query()
                    ->where('category_id', $categoryService['id'])
                    ->filter(Request::only('search', 'active'))
                    ->sort(Request::only('order_by', 'order_direction'))
                    ->orderBy('sort')
                    ->orderBy('id', 'DESC')->paginate(auth()->user()['per_page'])->withQueryString()
            ),
            'category' => $categoryService
        ]);
    }

    /**
     * Обновление сортировки категории услуги
     *
     * @param \Illuminate\Http\Request $request
     * @param \Modules\Services\App\Models\CategoryService $categoryService
     * @return JsonResponse
     */
    public function updateSort(
        \Illuminate\Http\Request $request,
        \Modules\Services\App\Models\CategoryService $categoryService
    ): JsonResponse
    {
        $categoryService['sort'] = $request->input(key: 'sort');
        $categoryService->save();

        return response()->json(['success' => true]);
    }

    /**
     * Получение записей согласно заданной сортировки
     *
     * @param \Illuminate\Http\Request $request
     * @return JsonResponse
     */
    public function getServicesCategorySort(\Illuminate\Http\Request $request): JsonResponse
    {
        $sort = $request->input(key: 'sort');

        return response()->json(['categoryServices' => CategoryServiceResource::collection(
            \Modules\Services\App\Models\CategoryService::query()
            ->withCount('services')
            ->orderBy('sort', $sort)
            ->orderBy('id', $sort)
            ->get())]);
    }
}
