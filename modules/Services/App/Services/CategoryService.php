<?php

namespace Modules\Services\App\Services;

use Modules\Services\App\Requests\Category\StoreRequest;
use Modules\Services\App\Requests\Category\UpdateRequest;
use Modules\Services\App\Resources\CategoryServiceResource;

class CategoryService
{
    /**
     * Сохранение категории
     *
     * @param StoreRequest $request
     *
     * @return CategoryServiceResource
     */
    public function store(StoreRequest $request): CategoryServiceResource
    {
        $category = new \Modules\Services\App\Models\CategoryService($request->validated());
        $category->save();
        return new CategoryServiceResource($category);
    }

    /**
     * Обновление категории
     *
     * @param UpdateRequest $request
     * @param \Modules\Services\App\Models\CategoryService $categoryService
     *
     * @return CategoryServiceResource
     */
    public function update(
        UpdateRequest $request,
        \Modules\Services\App\Models\CategoryService $categoryService
    ): CategoryServiceResource
    {
        $categoryService->update($request->validated());
        return new CategoryServiceResource($categoryService);
    }
}
