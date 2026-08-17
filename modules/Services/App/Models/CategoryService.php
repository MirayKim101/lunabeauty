<?php

namespace Modules\Services\App\Models;

use App\Models\BaseModel;
use Galtsevt\LaravelSeo\App\Traits\HasSeo;
use Galtsevt\LaravelStorage\App\Interfaces\Imageable;
use Galtsevt\LaravelStorage\App\Traits\HasImages;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Kontur\Dashboard\App\Casts\HtmlPurify;

class CategoryService extends BaseModel implements Imageable
{
    use HasFactory, HasImages, HasSeo;

    protected $fillable = [
        'name',
        'alias',
        'description',
        'sort'
    ];

    protected $casts = [
        'description' => HtmlPurify::class,
    ];

    public function image()
    {
        return $this->getImagesByGroup('preview')?->first();
    }

    public function imageGroups(): array
    {
        return [
            'preview' => [
                'single' => true,
            ],
        ];
    }

    /**
     * Получает модели услуг
     *
     * @return HasMany
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'category_id');
    }

    /**
     * Путь - ссылка к категории
     */
    public function getPath(): string
    {
        return 'category/' . $this['alias'];
    }
}
