<?php declare(strict_types=1);

namespace Addons\Plugins\Demo\Events\Observers;

use Addons\Channels\Chat\Models\Widget;
use Addons\Plugins\Demo\Seeds\Chat\WidgetSeeder;

use function array_merge;

class WidgetObserver
{
    public function updating(Widget $model): void
    {
        if (! $this->isProtectedWidget($model)) {
            return;
        }

        $attributes = [];
        foreach ($this->protectedAttributes() as $attribute) {
            $attributes[$attribute] = $model->getRawOriginal($attribute);
        }

        $model->setRawAttributes(array_merge($model->getAttributes(), $attributes));
    }

    public function deleting(Widget $widget): ?bool
    {
        if ($this->isProtectedWidget($widget)) {
            return false;
        }

        return null;
    }

    /**
     * Prevent changing these attributes on the protected widget, the demo brand template depends on them.
     *
     * @return string[]
     */
    protected function protectedAttributes(): array
    {
        return ['hash', 'brand_id'];
    }

    protected function isProtectedWidget(Widget $widget): bool
    {
        return $widget->getOriginal('hash') === WidgetSeeder::HASH;
    }
}
