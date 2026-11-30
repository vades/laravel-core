<?php

namespace App\Services\Widgets;

use Illuminate\Http\Request;
use App\Models\Widget;
use Illuminate\Support\Facades\Cache;
use App\Services\DomainManagerService;

class WidgetManager
{

    public function __construct(
        private readonly DomainManagerService $domainManager
    ) {}

    public function render(
        string $slug,
        array $options = []

    ): string {
        $locale = app()->getLocale();
        $projectSlug = $this->domainManager->getSlug();
        $cacheKey = "widget:{$slug}:{$projectSlug}:{$locale}";
        $widget = Cache::remember(
            $cacheKey,
            now()->addHour(),
            fn() => Widget::query()
                ->publishedByType()
                ->where('slug', $slug)
                ->first()
        );

        /*  $widget = Widget::publishedByType()
                ->where('slug', $slug)
                ->first(); */

        if (!$widget) {
            return '';
        }

        $rendererClass = $widget->content_type->renderer();

        return app($rendererClass)
            ->render($widget, $options);
    }
}
