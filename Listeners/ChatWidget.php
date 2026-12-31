<?php declare(strict_types=1);

namespace Addons\Plugins\Demo\Listeners;

use Addons\Channels\Chat\Models\Widget;
use Addons\Plugins\Demo\Seeds\Chat\WidgetSeeder;
use Illuminate\Support\Facades\Route;

use function current_brand;
use function e;
use function route;
use function view;

class ChatWidget
{
    /**
     * Register the embed code when viewing the brand of the seeded widget.
     */
    public function compose(): void
    {
        if (! Route::has('ticket.channel.chat.js')) {
            return;
        }

        $widget = Widget::where('hash', WidgetSeeder::HASH)->first();
        if ($widget === null || $widget->brand_id !== current_brand()) {
            return;
        }

        view()->hook('frontend.body_end', self::class);
    }

    /**
     * Embed code of the seeded widget.
     */
    public function hook(): string
    {
        $baseUrl = e(route('ticket.channel.chat.base'));
        $assetUrl = e(route('ticket.channel.chat.js'));
        $hash = WidgetSeeder::HASH;

        return <<<END
<script>
    window.supportpalAsyncInit = function () {
        SupportPal.init({
            baseURL: "{$baseUrl}",
            hash: "{$hash}"
        });
    };
</script>
<script async src="{$assetUrl}"></script>
END;
    }
}
