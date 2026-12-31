<?php declare(strict_types=1);

namespace Addons\Plugins\Demo\Seeds\Chat;

use App\Modules\Core\Controllers\Database\Seed\Seeder;
use App\Modules\Core\Models\ActivityLog\Attribute;
use App\Modules\Core\Models\ActivityLog\DynamicValue;
use App\Modules\Core\Models\ActivityLog\Type;
use App\Modules\Core\Models\Brand;
use App\Modules\Ticket\Models\Channel;
use App\Modules\Ticket\Models\Department;
use App\Modules\Ticket\Models\DepartmentEmail;
use App\Modules\Ticket\Models\Priority;
use App\Modules\Ticket\Models\Status;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\DB;

use function inet_pton;
use function json_encode;
use function time;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $time = time();

        $brand = Brand::where('name', 'Brand Demo')->firstOrFail();
        $chat = Channel::where('name', 'Chat')->firstOrFail()->id;
        $web = Channel::where('name', 'Web')->firstOrFail()->id;
        $operator = User::operator()->firstOrFail();
        $bot = User::bot()->firstOrFail();
        $barry = User::where('email', 'bklein@echo.xyz')->firstOrFail();
        $patrick = User::where('email', 'user@demo.com')->where('brand_id', $brand->id)->firstOrFail();

        $widget = DB::table('ticket_channel_chat_widget')->where('hash', WidgetSeeder::HASH)->first();
        $sales = DB::table('ticket_channel_chat_widget_conversation')
            ->where('widget_id', $widget->id)
            ->where('name', 'Talk to sales')
            ->first();
        $support = DB::table('ticket_channel_chat_widget_conversation')
            ->where('widget_id', $widget->id)
            ->where('name', 'Get help with the software')
            ->first();

        $ticket1 = DB::table('ticket')->insertGetId([
            'number'      => 'SALES-27418',
            'department_id' => Department::where('name', 'Sales')->firstOrFail()->id,
            'department_email_id' => DepartmentEmail::where('address', 'brandsales@demo.com')->firstOrFail()->id,
            'brand_id'    => $brand->id,
            'channel_id'  => $chat,
            'user_id'     => $barry->id,
            'status_id'   => Status::where('name', 'Open')->firstOrFail()->id,
            'priority_id' => Priority::where('name', 'Low')->firstOrFail()->id,
            'sla_plan_id' => null,
            'subject'     => 'Do you offer a discount for charities?',
            'due_time'    => null,
            'internal'    => 0,
            'locked'      => 0,
            'has_draft'   => 0,
            'last_reply_time' => $time - 300,
            'created_at'  => $time - 780,
            'updated_at'  => $time - 300
        ]);

        $ticket2 = DB::table('ticket')->insertGetId([
            'number'      => '4158306',
            'department_id' => Department::where('name', 'Support')->firstOrFail()->id,
            'department_email_id' => DepartmentEmail::where('address', 'brandsupport@demo.com')->firstOrFail()->id,
            'brand_id'    => $brand->id,
            'channel_id'  => $chat,
            'user_id'     => $patrick->id,
            'status_id'   => Status::where('name', 'Closed')->firstOrFail()->id,
            'priority_id' => Priority::where('name', 'Medium')->firstOrFail()->id,
            'sla_plan_id' => null,
            'subject'     => 'How do I change the logo shown on the help desk?',
            'due_time'    => null,
            'internal'    => 0,
            'locked'      => 0,
            'has_draft'   => 0,
            'last_reply_time' => $time - 21000,
            'created_at'  => $time - 21600,
            'updated_at'  => $time - 20900
        ]);

        DB::table('ticket_channel_chat_ticket_widget')->insert([
            [ 'ticket_id' => $ticket1, 'widget_id' => $widget->id, 'conversation_id' => $sales->id ],
            [ 'ticket_id' => $ticket2, 'widget_id' => $widget->id, 'conversation_id' => $support->id ],
        ]);

        // Insert messages along with their timeline entries
        $addMessageWithTimelineEntry = function (array $data) {
            $messageId = DB::table('ticket_message')->insertGetId($data + [
                'user_ip_address' => inet_pton('81.8.12.192'),
                'type'            => 0,
                'purified_text'   => $data['text'],
                'is_draft'        => 0,
                'updated_at'      => $data['created_at']
            ]);

            DB::table('ticket_timeline')->insert([
                'ticket_id'         => $data['ticket_id'],
                'ticket_message_id' => $messageId,
                'activity_log_id'   => null,
                'created_at'        => $data['created_at'],
                'updated_at'        => $data['created_at'],
            ]);
        };

        $addMessageWithTimelineEntry([
            'ticket_id'   => $ticket1,
            'channel_id'  => $chat,
            'user_id'     => $barry->id,
            'user_name'   => $barry->formatted_name,
            'by'          => 1,
            'excerpt'     => 'Do you offer a discount for charities?',
            'text'        => '<div class="sp-editor-content"><p>Do you offer a discount for charities?</p></div>',
            'created_at'  => $time - 780
        ]);

        $addMessageWithTimelineEntry([
            'ticket_id'   => $ticket1,
            'channel_id'  => $web,
            'user_id'     => $operator->id,
            'user_name'   => $operator->formatted_name,
            'by'          => 0,
            'excerpt'     => 'Hi Barry, we do! Registered charities and non-profits get 20% off any license.',
            'text'        => '<div class="sp-editor-content"><p>Hi Barry, we do! Registered charities and non-profits get 20% off any license. Which plan were you looking at?</p></div>',
            'created_at'  => $time - 660
        ]);

        $addMessageWithTimelineEntry([
            'ticket_id'   => $ticket1,
            'channel_id'  => $chat,
            'user_id'     => $barry->id,
            'user_name'   => $barry->formatted_name,
            'by'          => 1,
            'excerpt'     => 'That\'s great. We have five operators so probably the monthly plan',
            'text'        => '<div class="sp-editor-content"><p>That\'s great. We have five operators so probably the monthly plan, what do you need from us to apply the discount?</p></div>',
            'created_at'  => $time - 300
        ]);

        $addMessageWithTimelineEntry([
            'ticket_id'   => $ticket2,
            'channel_id'  => $chat,
            'user_id'     => $patrick->id,
            'user_name'   => $patrick->formatted_name,
            'by'          => 1,
            'excerpt'     => 'How do I change the logo shown on the help desk?',
            'text'        => '<div class="sp-editor-content"><p>How do I change the logo shown on the help desk?</p></div>',
            'created_at'  => $time - 21600
        ]);

        $addMessageWithTimelineEntry([
            'ticket_id'   => $ticket2,
            'channel_id'  => $web,
            'user_id'     => $operator->id,
            'user_name'   => $operator->formatted_name,
            'by'          => 0,
            'excerpt'     => 'Hi Patrick, you can upload a new logo in the operator panel under Settings',
            'text'        => '<div class="sp-editor-content"><p>Hi Patrick, you can upload a new logo in the operator panel under Settings -> Core -> Brands. Edit your brand and you\'ll find the logo options on the Website tab.</p></div>',
            'created_at'  => $time - 21300
        ]);

        $addMessageWithTimelineEntry([
            'ticket_id'   => $ticket2,
            'channel_id'  => $chat,
            'user_id'     => $patrick->id,
            'user_name'   => $patrick->formatted_name,
            'by'          => 1,
            'excerpt'     => 'Found it, thanks for the quick reply!',
            'text'        => '<div class="sp-editor-content"><p>Found it, thanks for the quick reply!</p></div>',
            'created_at'  => $time - 21000
        ]);

        DB::table('activity_log')->insert([
            [
                'type'          => Type::User->value,
                'rel_name'      => 'SALES-27418',
                'rel_id'        => $ticket1,
                'rel_route'     => 'ticket.operator.ticket.show',
                'section'       => 'ticket.ticket',
                'user_id'       => $barry->id,
                'user_name'     => $barry->formatted_name,
                'event_name'    => 'ticket_opened',
                'ip'            => inet_pton('81.8.12.192'),
                'created_at'    => $time - 780,
                'updated_at'    => $time - 780
            ],
            [
                'type'          => Type::User->value,
                'rel_name'      => '4158306',
                'rel_id'        => $ticket2,
                'rel_route'     => 'ticket.operator.ticket.show',
                'section'       => 'ticket.ticket',
                'user_id'       => $patrick->id,
                'user_name'     => $patrick->formatted_name,
                'event_name'    => 'ticket_opened',
                'ip'            => inet_pton('81.8.12.192'),
                'created_at'    => $time - 21600,
                'updated_at'    => $time - 21600
            ],
        ]);

        // Insert ticket events (opening messages, status changes) along with their timeline entries
        $addEventWithTimelineEntry = function (array $data) {
            $logId = DB::table('activity_log')->insertGetId($data);

            DB::table('ticket_timeline')->insert([
                'ticket_id'         => $data['rel_id'],
                'ticket_message_id' => null,
                'activity_log_id'   => $logId,
                'created_at'        => $data['created_at'],
                'updated_at'        => $data['updated_at'],
            ]);
        };

        $addEventWithTimelineEntry([
            'type'          => Type::System->value,
            'rel_name'      => 'SALES-27418',
            'rel_id'        => $ticket1,
            'rel_route'     => 'ticket.operator.ticket.show',
            'section'       => 'ticket.ticket',
            'user_id'       => $bot->id,
            'user_name'     => $bot->formatted_name,
            'event_name'    => 'Channels#Chat::log.open_message',
            'extra'         => json_encode(['open_message' => $sales->open_message]),
            'created_at'    => $time - 790,
            'updated_at'    => $time - 790
        ]);

        $addEventWithTimelineEntry([
            'type'          => Type::System->value,
            'rel_name'      => '4158306',
            'rel_id'        => $ticket2,
            'rel_route'     => 'ticket.operator.ticket.show',
            'section'       => 'ticket.ticket',
            'user_id'       => $bot->id,
            'user_name'     => $bot->formatted_name,
            'event_name'    => 'Channels#Chat::log.open_message',
            'extra'         => json_encode(['open_message' => $support->open_message]),
            'created_at'    => $time - 21610,
            'updated_at'    => $time - 21610
        ]);

        // Ticket 2 - closed after the last user reply.
        $addEventWithTimelineEntry([
            'type'          => Type::Operator->value,
            'rel_name'      => '4158306',
            'rel_id'        => $ticket2,
            'rel_route'     => 'ticket.operator.ticket.show',
            'section'       => 'ticket.ticket',
            'user_id'       => $operator->id,
            'user_name'     => $operator->formatted_name,
            'event_name'    => 'ticket_status_updated',
            'extra'         => json_encode([
                'old_value' => DynamicValue::create(
                    new Attribute(Status::where('name', 'Open')->firstOrFail()->id, Status::class),
                    'Open'
                ),
                'new_value' => DynamicValue::create(
                    new Attribute(Status::where('name', 'Closed')->firstOrFail()->id, Status::class),
                    'Closed'
                ),
            ]),
            'ip'            => inet_pton('81.8.12.192'),
            'created_at'    => $time - 20900,
            'updated_at'    => $time - 20900
        ]);
    }
}
