<?php declare(strict_types=1);

namespace Addons\Plugins\Demo\Seeds\Chat;

use App\Modules\Core\Controllers\Database\Seed\Seeder;
use App\Modules\Core\Models\Brand;
use App\Modules\Selfservice\Models\Type;
use App\Modules\Ticket\Models\Department;
use App\Modules\Ticket\Models\Priority;
use Illuminate\Support\Facades\DB;

use function json_encode;
use function time;

class WidgetSeeder extends Seeder
{
    /**
     * Hash of the widget embedded in the frontend of the demo brand.
     */
    const HASH = 'demoBrandChat';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $time = time();
        $brand = Brand::where('name', 'Brand Demo')->firstOrFail();

        $widget = DB::table('ticket_channel_chat_widget')->insertGetId([
            'name'                   => 'Brand Demo',
            'hash'                   => self::HASH,
            'brand_id'               => $brand->id,
            'type'                   => 'popup',
            'position'               => 'right',
            'colour'                 => '#E74C3C',
            'button_icon'            => 'fa-comments',
            'button_icon_label'      => 'Comments',
            'template_mode'          => 0,
            'require_authentication' => 0,
            'messages'               => json_encode(['en' => ['dock_text' => 'Chat with us']]),
            'created_at'             => $time,
            'updated_at'             => $time
        ]);

        DB::table('ticket_channel_chat_widget_conversation')->insert([
            [
                'widget_id'     => $widget,
                'icon'          => 'fa-message',
                'icon_label'    => 'Message',
                'name'          => 'Talk to sales',
                'priority_id'   => Priority::where('name', 'Low')->firstOrFail()->id,
                'department_id' => Department::where('name', 'Sales')->firstOrFail()->id,
                'open_message'  => 'Hi there, thinking about choosing us? Ask us anything about our software or pricing.',
                'order'         => 0,
                'created_at'    => $time,
                'updated_at'    => $time
            ],
            [
                'widget_id'     => $widget,
                'icon'          => 'fa-life-ring',
                'icon_label'    => 'Life Ring',
                'name'          => 'Get help with the software',
                'priority_id'   => Priority::where('name', 'Medium')->firstOrFail()->id,
                'department_id' => Department::where('name', 'Support')->firstOrFail()->id,
                'open_message'  => 'Hi there, how can we help you today?',
                'order'         => 1,
                'created_at'    => $time,
                'updated_at'    => $time
            ],
        ]);

        DB::table('ticket_channel_chat_widget_selfservice')->insert([
            'widget_id'  => $widget,
            'name'       => 'Search our documentation',
            'type_id'    => Type::where('brand_id', $brand->id)->where('name', 'Documentation')->firstOrFail()->id,
            'order'      => 0,
            'created_at' => $time,
            'updated_at' => $time
        ]);

        DB::table('ticket_channel_chat_widget_external')->insert([
            'widget_id'  => $widget,
            'icon'       => 'fa-circle-question',
            'icon_label' => 'Question Mark',
            'name'       => 'Visit our website',
            'url'        => 'https://www.supportpal.com',
            'order'      => 0,
            'created_at' => $time,
            'updated_at' => $time
        ]);
    }
}
