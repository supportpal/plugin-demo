<?php declare(strict_types=1);

namespace Addons\Plugins\Demo\Seeds\Tickets;

use App\Modules\Core\Controllers\Database\Seed\Seeder;
use App\Modules\Core\Models\ActivityLog\Attribute;
use App\Modules\Core\Models\ActivityLog\DynamicValue;
use App\Modules\Core\Models\ActivityLog\RelNameOptions;
use App\Modules\Core\Models\Brand;
use App\Modules\Core\Models\FeedbackRating;
use App\Modules\Ticket\Models\Channel;
use App\Modules\Ticket\Models\Department;
use App\Modules\Ticket\Models\DepartmentEmail;
use App\Modules\Ticket\Models\Priority;
use App\Modules\Ticket\Models\SlaPlan;
use App\Modules\Ticket\Models\Status;
use App\Modules\Ticket\Models\Tag;
use App\Modules\Ticket\Models\TicketCustomField;
use App\Modules\Ticket\Models\TicketCustomFieldOption;
use App\Modules\User\Models\User;
use Crypt;
use DB;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $time = time();

        $ticket1 = DB::table('ticket')->insertGetId([
            'number'      => '5872912',
            'department_id' => Department::where('name', 'Bugs')->firstOrFail()->id,
            'department_email_id' => DepartmentEmail::where('address', 'support@acmeltd.com')->firstOrFail()->id,
            'brand_id'    => Brand::where('name', 'SupportPal')->firstOrFail()->id,
            'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
            'user_id'     => User::where('email', 'user@demo.com')->firstOrFail()->id,
            'status_id'   => Status::where('name', 'Open')->firstOrFail()->id,
            'priority_id' => Priority::where('name', 'Medium')->firstOrFail()->id,
            'sla_plan_id' => SlaPlan::where('name', 'Technical Support')->firstOrFail()->id,
            'subject'     => 'Problems setting up email piping',
            'due_time'    => $time + 61200,
            'internal'    => 0,
            'locked'      => 0,
            'has_draft'   => 1,
            'last_reply_time' => $time - 3600,
            'created_at'  => $time - 3600,
            'updated_at'  => $time - 1739
        ]);

        $ticket2 = DB::table('ticket')->insertGetId([
            'number'      => 'SALES-63959',
            'department_id' => Department::where('name', 'Sales')->firstOrFail()->id,
            'department_email_id' => DepartmentEmail::where('address', 'brandsales@demo.com')->firstOrFail()->id,
            'brand_id'    => Brand::where('name', 'Brand Demo')->firstOrFail()->id,
            'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
            'user_id'     => User::where('email', 'bklein@echo.xyz')->firstOrFail()->id,
            'status_id'   => Status::where('name', 'Open')->firstOrFail()->id,
            'priority_id' => Priority::where('name', 'Low')->firstOrFail()->id,
            'sla_plan_id' => null,
            'subject'     => 'Would like to buy your software',
            'due_time'    => null,
            'internal'    => 0,
            'locked'      => 0,
            'has_draft'   => 0,
            'last_reply_time' => $time,
            'created_at'  => $time,
            'updated_at'  => $time
        ]);

        $ticket3 = DB::table('ticket')->insertGetId([
            'number'      => '7483029',
            'department_id' => Department::where('name', 'Services')->firstOrFail()->id,
            'department_email_id' => DepartmentEmail::where('address', 'brandservices@demo.com')->firstOrFail()->id,
            'brand_id'    => Brand::where('name', 'Brand Demo')->firstOrFail()->id,
            'channel_id'  => Channel::where('name', 'Email')->firstOrFail()->id,
            'user_id'     => User::where('email', 'bklein@echo.xyz')->firstOrFail()->id,
            'status_id'   => Status::where('name', 'In-Progress')->firstOrFail()->id,
            'priority_id' => Priority::where('name', 'Low')->firstOrFail()->id,
            'sla_plan_id' => null,
            'subject'     => 'Quote for Slack plugin',
            'due_time'    => null,
            'internal'    => 0,
            'locked'      => 0,
            'has_draft'   => 0,
            'last_reply_time' => $time - 2500,
            'created_at'  => $time - 10400,
            'updated_at'  => $time - 2500,
        ]);

        $ticket4 = DB::table('ticket')->insertGetId([
            'number'      => 'SALES-03139',
            'department_id' => Department::where('name', 'Billing')->firstOrFail()->id,
            'department_email_id' => DepartmentEmail::where('address', 'billing@acmeltd.com')->firstOrFail()->id,
            'brand_id'    => Brand::where('name', 'SupportPal')->firstOrFail()->id,
            'channel_id'  => Channel::where('name', 'API')->firstOrFail()->id,
            'user_id'     => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->id,
            'status_id'   => Status::where('name', 'Closed')->firstOrFail()->id,
            'priority_id' => Priority::where('name', 'High')->firstOrFail()->id,
            'sla_plan_id' => null,
            'subject'     => 'Payment issue with credit card',
            'due_time'    => null,
            'internal'    => 0,
            'locked'      => 1,
            'has_draft'   => 0,
            'last_reply_time' => $time - 86650,
            'created_at'  => $time - 87600,
            'updated_at'  => $time - 86650,
        ]);

        $ticket5 = DB::table('ticket')->insertGetId([
            'number'      => '1354619',
            'department_id' => Department::where('name', 'Support')->firstOrFail()->id,
            'department_email_id' => DepartmentEmail::where('address', 'support@acmeltd.com')->firstOrFail()->id,
            'brand_id'    => Brand::where('name', 'SupportPal')->firstOrFail()->id,
            'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
            'user_id'     => User::where('email', 'user@demo.com')->firstOrFail()->id,
            'status_id'   => Status::where('name', 'Awaiting Reply')->firstOrFail()->id,
            'priority_id' => Priority::where('name', 'Medium')->firstOrFail()->id,
            'sla_plan_id' => SlaPlan::where('name', 'Technical Support')->firstOrFail()->id,
            'subject'     => 'Suggestion to add 2FA as an option for admins',
            'due_time'    => $time + 61200,
            'internal'    => 0,
            'locked'      => 0,
            'has_draft'   => 0,
            'last_reply_time' => $time - 6800,
            'created_at'  => $time - 7400,
            'updated_at'  => $time - 6800
        ]);

        $ticket6 = DB::table('ticket')->insertGetId([
            'number'      => '9594392',
            'department_id' => Department::where('name', 'Support')->firstOrFail()->id,
            'department_email_id' => DepartmentEmail::where('address', 'support@acmeltd.com')->firstOrFail()->id,
            'brand_id'    => Brand::where('name', 'SupportPal')->firstOrFail()->id,
            'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
            'user_id'     => User::operator()->firstOrFail()->id,
            'status_id'   => Status::where('name', 'Open')->firstOrFail()->id,
            'priority_id' => Priority::where('name', 'Critical')->firstOrFail()->id,
            'sla_plan_id' => SlaPlan::where('name', 'Technical Support')->firstOrFail()->id,
            'subject'     => 'New hard drive required in server',
            'due_time'    => $time + 11596,
            'internal'    => 1,
            'locked'      => 0,
            'has_draft'   => 0,
            'last_reply_time' => $time - 100,
            'created_at'  => $time - 2804,
            'updated_at'  => $time - 100,
        ]);

        $ticket7 = DB::table('ticket')->insertGetId([
            'number'      => '3820174',
            'department_id' => Department::where('name', 'Support')->firstOrFail()->id,
            'department_email_id' => DepartmentEmail::where('address', 'support@acmeltd.com')->firstOrFail()->id,
            'brand_id'    => Brand::where('name', 'SupportPal')->firstOrFail()->id,
            'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
            'user_id'     => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->id,
            'status_id'   => Status::where('name', 'Open')->firstOrFail()->id,
            'priority_id' => Priority::where('name', 'Medium')->firstOrFail()->id,
            'sla_plan_id' => SlaPlan::where('name', 'Technical Support')->firstOrFail()->id,
            'subject'     => 'Upgrading to the latest version',
            'due_time'    => $time + 43200,
            'internal'    => 0,
            'locked'      => 0,
            'has_draft'   => 0,
            'last_reply_time' => $time - 1200,
            'created_at'  => $time - 14400,
            'updated_at'  => $time - 1200,
        ]);

        $ticket8 = DB::table('ticket')->insertGetId([
            'number'      => '6410385',
            'department_id' => Department::where('name', 'Support')->firstOrFail()->id,
            'department_email_id' => DepartmentEmail::where('address', 'brandsupport@demo.com')->firstOrFail()->id,
            'brand_id'    => Brand::where('name', 'Brand Demo')->firstOrFail()->id,
            'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
            'user_id'     => User::where('email', 'user@demo.com')->where('brand_id', Brand::where('name', 'Brand Demo')->firstOrFail()->id)->firstOrFail()->id,
            'status_id'   => Status::where('name', 'Awaiting Reply')->firstOrFail()->id,
            'priority_id' => Priority::where('name', 'Low')->firstOrFail()->id,
            'sla_plan_id' => null,
            'subject'     => 'Moving our license to a new server',
            'due_time'    => null,
            'internal'    => 0,
            'locked'      => 0,
            'has_draft'   => 0,
            'last_reply_time' => $time - 4200,
            'created_at'  => $time - 18000,
            'updated_at'  => $time - 4200,
        ]);

        $ticket9 = DB::table('ticket')->insertGetId([
            'number'      => '2290647',
            'department_id' => Department::where('name', 'Bugs')->firstOrFail()->id,
            'department_email_id' => DepartmentEmail::where('address', 'support@acmeltd.com')->firstOrFail()->id,
            'brand_id'    => Brand::where('name', 'SupportPal')->firstOrFail()->id,
            'channel_id'  => Channel::where('name', 'Email')->firstOrFail()->id,
            'user_id'     => User::where('email', 'joe@bloggs.corp')->firstOrFail()->id,
            'status_id'   => Status::where('name', 'Open')->firstOrFail()->id,
            'priority_id' => Priority::where('name', 'High')->firstOrFail()->id,
            'sla_plan_id' => SlaPlan::where('name', 'Technical Support')->firstOrFail()->id,
            'subject'     => 'Error when uploading large attachments',
            'due_time'    => $time + 25200,
            'internal'    => 0,
            'locked'      => 0,
            'has_draft'   => 0,
            'last_reply_time' => $time - 900,
            'created_at'  => $time - 900,
            'updated_at'  => $time - 900,
        ]);

        $ticket10 = DB::table('ticket')->insertGetId([
            'number'      => 'SALES-48215',
            'department_id' => Department::where('name', 'Sales')->firstOrFail()->id,
            'department_email_id' => DepartmentEmail::where('address', 'sales@acmeltd.com')->firstOrFail()->id,
            'brand_id'    => Brand::where('name', 'SupportPal')->firstOrFail()->id,
            'channel_id'  => Channel::where('name', 'Email')->firstOrFail()->id,
            'user_id'     => User::where('email', 'andersonc@myemail.com')->firstOrFail()->id,
            'status_id'   => Status::where('name', 'Open')->firstOrFail()->id,
            'priority_id' => Priority::where('name', 'Low')->firstOrFail()->id,
            'sla_plan_id' => null,
            'subject'     => 'Installation service',
            'due_time'    => null,
            'internal'    => 0,
            'locked'      => 0,
            'has_draft'   => 0,
            'last_reply_time' => $time - 5400,
            'created_at'  => $time - 5400,
            'updated_at'  => $time - 5400,
        ]);

        // Insert messages
        DB::table('ticket_message')->insert([
            [
                'ticket_id'   => $ticket1,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::where('email', 'user@demo.com')->firstOrFail()->id,
                'user_name'   => User::where('email', 'user@demo.com')->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 1,
                'type'        => 0,
                'excerpt'     => 'Hi there, I am having trouble setting up email piping on my server.',
                'text'        => $text = 'Hi there,<br /><br />I am having trouble setting up email piping on my server.<br /><br />I keep getting a \'local delivery failed\' message when trying to send an email to the department email address. Do you know what I might be doing wrong?<br /><br />Patrick',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 3600,
                'updated_at'  => $time - 3600
            ],
            [
                'ticket_id'   => $ticket1,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::operator()->firstOrFail()->id,
                'user_name'   => User::operator()->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 0,
                'type'        => 0,
                'excerpt'     => 'Hi Patrick, Thanks for contacting us, I\'ll try to help you with your problem.',
                'text'        => $text = 'Hi Patrick,<br /><br />Thanks for contacting us, I\'ll try to help you with your problem.<br /><br />If you\'re using cPanel, you may have to set the file permissions (CHMOD) on the \'pipe\' file in the main install directory to 755.<br /><br />Please give that a shot and let us kn',
                'purified_text' => $text,
                'is_draft'    => 1,
                'created_at'  => $time - 1739,
                'updated_at'  => $time - 1739
            ],
            [
                'ticket_id'   => $ticket2,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::where('email', 'bklein@echo.xyz')->firstOrFail()->id,
                'user_name'   => User::where('email', 'bklein@echo.xyz')->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 1,
                'type'        => 0,
                'excerpt'     => 'Hey, I am quite happy with the software trial and would like to look into purchasing',
                'text'        => $text = 'Hey,<br /><br />I am quite happy with the software trial and would like to look in to purchasing a license. Do you accept PayPal and how can I switch from my trial to a full license?<br /><br />Regards,<br />Barry',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time,
                'updated_at'  => $time
            ],
            [
                'ticket_id'   => $ticket3,
                'channel_id'  => Channel::where('name', 'Email')->firstOrFail()->id,
                'user_id'     => User::where('email', 'bklein@echo.xyz')->firstOrFail()->id,
                'user_name'   => User::where('email', 'bklein@echo.xyz')->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 1,
                'type'        => 0,
                'excerpt'     => 'Hello, We use Slack and would like the software to post notifications to our',
                'text'        => $text = 'Hello,<br /><br />We use Slack and would like the software to post notifications to our channel when actions happens, what would the cost be for a plugin that achieves this?<br /><br />Barry',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 10400,
                'updated_at'  => $time - 10400
            ],
            [
                'ticket_id'   => $ticket3,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::operator()->firstOrFail()->id,
                'user_name'   => User::operator()->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 0,
                'type'        => 0,
                'excerpt'     => 'Hi Barry, Thanks for contacting us. Could you please provide some more',
                'text'        => $text = 'Hi Barry,<br /><br />Thanks for contacting us.<br /><br />Could you please provide some more details about what you would expect the plugin to achieve, what notifications it should send in particular, and I will be able to send you a quote.<br /><br />-----<br />Best Regards,<br /><br />John Doe<br /><strong>Demo</strong>',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 8040,
                'updated_at'  => $time - 8040
            ],
            [
                'ticket_id'   => $ticket3,
                'channel_id'  => Channel::where('name', 'Email')->firstOrFail()->id,
                'user_id'     => User::where('email', 'bklein@echo.xyz')->firstOrFail()->id,
                'user_name'   => User::where('email', 'bklein@echo.xyz')->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 1,
                'type'        => 0,
                'excerpt'     => 'Hi John, I think primarily we need it to send all notifications that are sent',
                'text'        => $text = 'Hi John,<br /><br />I think primarily we need it to send all notifications that are sent by email to a main channel. It\'d also be great if it could send personal notifications directly to the operator using direct messages, but I\'m not sure if this is possible.<br /><br />I hope this provides enough detail, but please let me know if you need any more information.<br /><br />Barry',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 6100,
                'updated_at'  => $time - 6100
            ],
            [
                'ticket_id'   => $ticket3,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::operator()->firstOrFail()->id,
                'user_name'   => User::operator()->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 0,
                'type'        => 0,
                'excerpt'     => 'Hi Barry, Thanks we will review this internally and get back to you shortly',
                'text'        => $text = 'Hi Barry,<br /><br />Thanks, we will review this internally and get back to you shortly.<br /><br />-----<br />Best Regards,<br /><br />John Doe<br /><strong>Demo</strong>',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 3100,
                'updated_at'  => $time - 3100
            ],
            [
                'ticket_id'   => $ticket3,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::operator()->firstOrFail()->id,
                'user_name'   => User::operator()->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 0,
                'type'        => 1,
                'excerpt'     => 'It seems if you use @ instead of # at the start of the channel name',
                'text'        => $text = 'It seems if you use @ instead of # at the start of the channel name, you can message someone directly so I think it might be possible to achieve.',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 2500,
                'updated_at'  => $time - 2500
            ],
            [
                'ticket_id'   => $ticket4,
                'channel_id'  => Channel::where('name', 'API')->firstOrFail()->id,
                'user_id'     => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->id,
                'user_name'   => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 1,
                'type'        => 0,
                'excerpt'     => 'Hey there, We are having some issues paying with our credit card',
                'text'        => $text = 'Hey there,<br /><br />We are having some issues paying with our credit card, can you temporarily reactivate our service and we will pay as soon as we can.<br /><br />Thanks,<br />Jane',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 87600,
                'updated_at'  => $time - 87600
            ],
            [
                'ticket_id'   => $ticket4,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::operator()->firstOrFail()->id,
                'user_name'   => User::operator()->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 0,
                'type'        => 0,
                'excerpt'     => 'Hi Jane, No worries I\'ve just reactivated the service and we can give you 5 days',
                'text'        => $text = 'Hi Jane,<br /><br />No worries I\'ve just reactivated the service and we can give you 5 days to complete payment. I hope this is enough time, but let me know if you run in to any further trouble with it.<br /><br />-----<br />Best Regards,<br /><br />John Doe<br /><strong>Demo</strong>',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 87100,
                'updated_at'  => $time - 87100
            ],
            [
                'ticket_id'   => $ticket4,
                'channel_id'  => Channel::where('name', 'API')->firstOrFail()->id,
                'user_id'     => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->id,
                'user_name'   => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 1,
                'type'        => 0,
                'excerpt'     => 'Thanks! I managed to pay with another card, so you can close this ticket. Jane',
                'text'        => $text = 'Thanks! I managed to pay with another card, so you can close this ticket. <br /><br />Jane',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 86650,
                'updated_at'  => $time - 86650
            ],
            [
                'ticket_id'   => $ticket5,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::where('email', 'user@demo.com')->firstOrFail()->id,
                'user_name'   => User::where('email', 'user@demo.com')->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 1,
                'type'        => 0,
                'excerpt'     => 'Hi there, I thought it would be a nice additional feature to allow admins to set up two',
                'text'        => $text = 'Hi there,<br /><br />I thought it would be a nice additional feature to allow admins to set up two factor authentication (2FA) on their accounts for added security. You can integrate google authenticator and it will work with almost any mobile device with internet. What do you think?<br /><br />Patrick',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 7400,
                'updated_at'  => $time - 7400
            ],
            [
                'ticket_id'   => $ticket5,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::operator()->firstOrFail()->id,
                'user_name'   => User::operator()->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 0,
                'type'        => 0,
                'excerpt'     => 'Hi Patrick, Great idea! I\'ve logged this in our development tracker.',
                'text'        => $text = 'Hi Patrick,<br /><br />Great idea! I\'ve logged this in our development tracker. There are some premium solutions available, or do you think Google Authenticator is the best option out there?<br /><br />-----<br />Best Regards,<br /><br />John Doe<br /><strong>Demo</strong>',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 6800,
                'updated_at'  => $time - 6800
            ],
            [
                'ticket_id'   => $ticket6,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::operator()->where('email', 'operator2@demo.com')->firstOrFail()->id,
                'user_name'   => User::operator()->where('email', 'operator2@demo.com')->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 0,
                'type'        => 0,
                'excerpt'     => 'John - one of the hard drive is showing a warning light, can you order a new drive',
                'text'        => $text = 'John - one of the hard drive is showing a warning light, can you order a new drive and let me know when it arrives.',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 2804,
                'updated_at'  => $time - 2804
            ],
            [
                'ticket_id'   => $ticket6,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::operator()->firstOrFail()->id,
                'user_name'   => User::operator()->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 0,
                'type'        => 1,
                'excerpt'     => 'New drive ordered from Amazon and should arrive this evening.',
                'text'        => $text = 'New drive ordered from Amazon and should arrive this evening.',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 100,
                'updated_at'  => $time - 100
            ],
            [
                'ticket_id'   => $ticket7,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->id,
                'user_name'   => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 1,
                'type'        => 0,
                'excerpt'     => 'Hello, We are currently running version 2.0.2 and would like to upgrade to the latest release.',
                'text'        => $text = 'Hello,<br /><br />We are currently running version 2.0.2 and would like to upgrade to the latest release. We have made some changes to our frontend template, will these be lost when we upgrade?<br /><br />Thanks,<br />Jane',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 14400,
                'updated_at'  => $time - 14400
            ],
            [
                'ticket_id'   => $ticket7,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::operator()->firstOrFail()->id,
                'user_name'   => User::operator()->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 0,
                'type'        => 0,
                'excerpt'     => 'Hi Jane, Changes made in a custom template are kept when you upgrade, as only the default',
                'text'        => $text = 'Hi Jane,<br /><br />Changes made in a custom template are kept when you upgrade, as only the default template files are replaced. We would still recommend taking a backup of your files and database first, then following the upgrade guide in our documentation.<br /><br />-----<br />Best Regards,<br /><br />John Doe<br /><strong>Demo</strong>',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 9600,
                'updated_at'  => $time - 9600
            ],
            [
                'ticket_id'   => $ticket7,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->id,
                'user_name'   => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 1,
                'type'        => 0,
                'excerpt'     => 'Thanks John, the upgrade went through but we are now seeing a warning on the dashboard',
                'text'        => $text = 'Thanks John, the upgrade went through but we are now seeing a warning on the dashboard that the cron job has not run in the last hour. Is there anything we need to change after upgrading?<br /><br />Jane',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 1200,
                'updated_at'  => $time - 1200
            ],
            [
                'ticket_id'   => $ticket8,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::where('email', 'user@demo.com')->where('brand_id', Brand::where('name', 'Brand Demo')->firstOrFail()->id)->firstOrFail()->id,
                'user_name'   => User::where('email', 'user@demo.com')->where('brand_id', Brand::where('name', 'Brand Demo')->firstOrFail()->id)->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 1,
                'type'        => 0,
                'excerpt'     => 'Hi, We are moving our help desk to a new server next week and changing the domain name',
                'text'        => $text = 'Hi,<br /><br />We are moving our help desk to a new server next week and changing the domain name at the same time. What do we need to do so our license works on the new server?<br /><br />Patrick',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 18000,
                'updated_at'  => $time - 18000
            ],
            [
                'ticket_id'   => $ticket8,
                'channel_id'  => Channel::where('name', 'Web')->firstOrFail()->id,
                'user_id'     => User::operator()->firstOrFail()->id,
                'user_name'   => User::operator()->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 0,
                'type'        => 0,
                'excerpt'     => 'Hi Patrick, You can reissue your license from the Licenses section of the client area',
                'text'        => $text = 'Hi Patrick,<br /><br />You can reissue your license from the Licenses section of the client area, which allows it to be activated on the new server and domain. Once you have moved, log in to the new installation and the license will validate automatically. Let us know if you run in to any trouble.<br /><br />-----<br />Best Regards,<br /><br />John Doe<br /><strong>Demo</strong>',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 4200,
                'updated_at'  => $time - 4200
            ],
            [
                'ticket_id'   => $ticket9,
                'channel_id'  => Channel::where('name', 'Email')->firstOrFail()->id,
                'user_id'     => User::where('email', 'joe@bloggs.corp')->firstOrFail()->id,
                'user_name'   => User::where('email', 'joe@bloggs.corp')->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 1,
                'type'        => 0,
                'excerpt'     => 'Hi, Whenever I try to attach a file larger than about 5MB to a reply',
                'text'        => $text = 'Hi,<br /><br />Whenever I try to attach a file larger than about 5MB to a reply, the upload stops part way through and I get an error saying the file could not be uploaded. Smaller files work fine. Is there a limit I need to change somewhere?<br /><br />Thanks,<br />Joe',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 900,
                'updated_at'  => $time - 900
            ],
            [
                'ticket_id'   => $ticket10,
                'channel_id'  => Channel::where('name', 'Email')->firstOrFail()->id,
                'user_id'     => User::where('email', 'andersonc@myemail.com')->firstOrFail()->id,
                'user_name'   => User::where('email', 'andersonc@myemail.com')->firstOrFail()->formatted_name,
                'user_ip_address' => inet_pton('81.8.12.192'),
                'by'          => 1,
                'type'        => 0,
                'excerpt'     => 'Hello, We are interested in purchasing a license but don\'t have anyone in-house',
                'text'        => $text = 'Hello,<br /><br />We are interested in purchasing a license but don\'t have anyone in-house with server experience. Do you offer an installation service, and if so what does it include and how much does it cost?<br /><br />Kind regards,<br />Clare',
                'purified_text' => $text,
                'is_draft'    => 0,
                'created_at'  => $time - 5400,
                'updated_at'  => $time - 5400
            ],
        ]);

        // Insert custom field values
        DB::table('ticket_customfield_value')->insert([
            [
                'field_id'    => $fieldId = TicketCustomField::where('name', 'Installed Version')->firstOrFail()->id,
                'ticket_id'   => $ticket1,
                'value'       => TicketCustomFieldOption::where('field_id', $fieldId)->where('value', '2.0.2')->firstOrFail()->id,
                'created_at'  => $time,
                'updated_at'  => $time
            ],
            [
                'field_id'    => TicketCustomField::where('name', 'Installation URL')->firstOrFail()->id,
                'ticket_id'   => $ticket1,
                'value'       => 'http://mydomain.com/support',
                'created_at'  => $time,
                'updated_at'  => $time
            ],
            [
                'field_id'    => TicketCustomField::where('name', 'FTP Username')->firstOrFail()->id,
                'ticket_id'   => $ticket1,
                'value'       => Crypt::encrypt('myusername'),
                'created_at'  => $time,
                'updated_at'  => $time
            ],
            [
                'field_id'    => TicketCustomField::where('name', 'FTP Password')->firstOrFail()->id,
                'ticket_id'   => $ticket1,
                'value'       => Crypt::encrypt('mypassword'),
                'created_at'  => $time,
                'updated_at'  => $time
            ]
        ]);

        // Assign operator to tickets
        DB::table('ticket_operator_membership')->insert([
            [ 'ticket_id' => $ticket1, 'user_id' => User::operator()->firstOrFail()->id ],
            [ 'ticket_id' => $ticket7, 'user_id' => User::operator()->firstOrFail()->id ],
        ]);

        // Assign tags to tickets
        DB::table('ticket_tag_membership')->insert([
            [ 'ticket_id' => $ticket1, 'tag_id' => Tag::where('name', 'Bug')->firstOrFail()->id ],
            [ 'ticket_id' => $ticket9, 'tag_id' => Tag::where('name', 'Bug')->firstOrFail()->id ],
            [ 'ticket_id' => $ticket3, 'tag_id' => Tag::where('name', 'Custom Work')->firstOrFail()->id ],
            [ 'ticket_id' => $ticket5, 'tag_id' => Tag::where('name', 'Feature Request')->firstOrFail()->id ],
            [ 'ticket_id' => $ticket5, 'tag_id' => Tag::where('name', 'Logged')->firstOrFail()->id ],
        ]);

        // Add viewed records
        DB::table('ticket_viewed')->insert([
            [ 'ticket_id' => $ticket1, 'user_id' => User::operator()->firstOrFail()->id, 'user_type' => 1, 'updated_at' => $time - 1000 ],
            [ 'ticket_id' => $ticket3, 'user_id' => User::operator()->firstOrFail()->id, 'user_type' => 1, 'updated_at' => $time - 1000 ],
            [ 'ticket_id' => $ticket5, 'user_id' => User::operator()->firstOrFail()->id, 'user_type' => 1, 'updated_at' => $time - 1000 ],
            [ 'ticket_id' => $ticket6, 'user_id' => User::operator()->firstOrFail()->id, 'user_type' => 1, 'updated_at' => $time - 1000 ],
        ]);

        DB::table('activity_log')->insert([
            [
                'type'          => 2,
                'rel_name'      => '5872912',
                'rel_id'        => $ticket1,
                'rel_route'     => 'ticket.operator.ticket.show',
                'section'       => 'ticket.ticket',
                'user_id'       => User::where('email', 'user@demo.com')->firstOrFail()->id,
                'user_name'     => User::where('email', 'user@demo.com')->firstOrFail()->formatted_name,
                'event_name'    => 'ticket_opened',
                'ip'            => inet_pton('81.8.12.192'),
                'created_at'    => $time - 3600,
                'updated_at'    => $time - 3600
            ],
            [
                'type'          => 2,
                'rel_name'      => 'SALES-63959',
                'rel_id'        => $ticket2,
                'rel_route'     => 'ticket.operator.ticket.show',
                'section'       => 'ticket.ticket',
                'user_id'       => User::where('email', 'bklein@echo.xyz')->firstOrFail()->id,
                'user_name'     => User::where('email', 'bklein@echo.xyz')->firstOrFail()->formatted_name,
                'event_name'    => 'ticket_opened',
                'ip'            => inet_pton('81.8.12.192'),
                'created_at'    => $time,
                'updated_at'    => $time
            ],
            [
                'type'          => 2,
                'rel_name'      => '7483029',
                'rel_id'        => $ticket3,
                'rel_route'     => 'ticket.operator.ticket.show',
                'section'       => 'ticket.ticket',
                'user_id'       => User::where('email', 'bklein@echo.xyz')->firstOrFail()->id,
                'user_name'     => User::where('email', 'bklein@echo.xyz')->firstOrFail()->formatted_name,
                'event_name'    => 'ticket_opened',
                'ip'            => inet_pton('81.8.12.192'),
                'created_at'    => $time - 10400,
                'updated_at'    => $time - 10400
            ],
            [
                'type'          => 2,
                'rel_name'      => 'SALES-03139',
                'rel_id'        => $ticket4,
                'rel_route'     => 'ticket.operator.ticket.show',
                'section'       => 'ticket.ticket',
                'user_id'       => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->id,
                'user_name'     => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->formatted_name,
                'event_name'    => 'ticket_opened',
                'ip'            => inet_pton('81.8.12.192'),
                'created_at'    => $time - 87600,
                'updated_at'    => $time - 87600
            ],
            [
                'type'          => 2,
                'rel_name'      => '1354619',
                'rel_id'        => $ticket5,
                'rel_route'     => 'ticket.operator.ticket.show',
                'section'       => 'ticket.ticket',
                'user_id'     => User::where('email', 'user@demo.com')->firstOrFail()->id,
                'user_name'   => User::where('email', 'user@demo.com')->firstOrFail()->formatted_name,
                'event_name'    => 'ticket_opened',
                'ip'            => inet_pton('81.8.12.192'),
                'created_at'    => $time - 7400,
                'updated_at'    => $time - 7400
            ],
            [
                'type'          => 1,
                'rel_name'      => '9594392',
                'rel_id'        => $ticket6,
                'rel_route'     => 'ticket.operator.ticket.show',
                'section'       => 'ticket.ticket',
                'user_id'       => User::operator()->where('email', 'operator2@demo.com')->firstOrFail()->id,
                'user_name'     => User::operator()->where('email', 'operator2@demo.com')->firstOrFail()->formatted_name,
                'event_name'    => 'ticket_opened',
                'ip'            => inet_pton('81.8.12.192'),
                'created_at'    => $time - 2804,
                'updated_at'    => $time - 2804
            ],
            [
                'type'          => 2,
                'rel_name'      => '3820174',
                'rel_id'        => $ticket7,
                'rel_route'     => 'ticket.operator.ticket.show',
                'section'       => 'ticket.ticket',
                'user_id'       => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->id,
                'user_name'     => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->formatted_name,
                'event_name'    => 'ticket_opened',
                'ip'            => inet_pton('81.8.12.192'),
                'created_at'    => $time - 14400,
                'updated_at'    => $time - 14400
            ],
            [
                'type'          => 2,
                'rel_name'      => '6410385',
                'rel_id'        => $ticket8,
                'rel_route'     => 'ticket.operator.ticket.show',
                'section'       => 'ticket.ticket',
                'user_id'       => User::where('email', 'user@demo.com')->where('brand_id', Brand::where('name', 'Brand Demo')->firstOrFail()->id)->firstOrFail()->id,
                'user_name'     => User::where('email', 'user@demo.com')->where('brand_id', Brand::where('name', 'Brand Demo')->firstOrFail()->id)->firstOrFail()->formatted_name,
                'event_name'    => 'ticket_opened',
                'ip'            => inet_pton('81.8.12.192'),
                'created_at'    => $time - 18000,
                'updated_at'    => $time - 18000
            ],
            [
                'type'          => 2,
                'rel_name'      => '2290647',
                'rel_id'        => $ticket9,
                'rel_route'     => 'ticket.operator.ticket.show',
                'section'       => 'ticket.ticket',
                'user_id'       => User::where('email', 'joe@bloggs.corp')->firstOrFail()->id,
                'user_name'     => User::where('email', 'joe@bloggs.corp')->firstOrFail()->formatted_name,
                'event_name'    => 'ticket_opened',
                'ip'            => inet_pton('81.8.12.192'),
                'created_at'    => $time - 900,
                'updated_at'    => $time - 900
            ],
            [
                'type'          => 2,
                'rel_name'      => 'SALES-48215',
                'rel_id'        => $ticket10,
                'rel_route'     => 'ticket.operator.ticket.show',
                'section'       => 'ticket.ticket',
                'user_id'       => User::where('email', 'andersonc@myemail.com')->firstOrFail()->id,
                'user_name'     => User::where('email', 'andersonc@myemail.com')->firstOrFail()->formatted_name,
                'event_name'    => 'ticket_opened',
                'ip'            => inet_pton('81.8.12.192'),
                'created_at'    => $time - 5400,
                'updated_at'    => $time - 5400
            ],
        ]);

        // Insert ticket events (status changes, tags, locking, feedback) along with their timeline entries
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

        $statusValue = function (string $name) {
            return DynamicValue::create(
                new Attribute(Status::where('name', $name)->firstOrFail()->id, Status::class),
                $name
            );
        };

        // Ticket 3 - status changed and tag added with the last operator reply.
        $addEventWithTimelineEntry([
            'type'          => 1,
            'rel_name'      => '7483029',
            'rel_id'        => $ticket3,
            'rel_route'     => 'ticket.operator.ticket.show',
            'section'       => 'ticket.ticket',
            'user_id'       => User::operator()->firstOrFail()->id,
            'user_name'     => User::operator()->firstOrFail()->formatted_name,
            'event_name'    => 'ticket_status_updated',
            'extra'         => json_encode([
                'old_value' => $statusValue('Open'),
                'new_value' => $statusValue('In-Progress'),
            ]),
            'ip'            => inet_pton('81.8.12.192'),
            'created_at'    => $time - 3100,
            'updated_at'    => $time - 3100
        ]);

        $addEventWithTimelineEntry([
            'type'          => 1,
            'rel_name'      => '7483029',
            'rel_id'        => $ticket3,
            'rel_route'     => 'ticket.operator.ticket.show',
            'section'       => 'ticket.ticket',
            'user_id'       => User::operator()->firstOrFail()->id,
            'user_name'     => User::operator()->firstOrFail()->formatted_name,
            'event_name'    => 'ticket_tag_added_multiple',
            'extra'         => json_encode([
                'formatted_items' => Tag::formatCollectionForActivityLog(Tag::where('name', 'Custom Work')->get()),
            ]),
            'ip'            => inet_pton('81.8.12.192'),
            'created_at'    => $time - 3100,
            'updated_at'    => $time - 3100
        ]);

        // Ticket 4 - closed and locked after the last user reply, then the user left feedback.
        $addEventWithTimelineEntry([
            'type'          => 1,
            'rel_name'      => 'SALES-03139',
            'rel_id'        => $ticket4,
            'rel_route'     => 'ticket.operator.ticket.show',
            'section'       => 'ticket.ticket',
            'user_id'       => User::operator()->firstOrFail()->id,
            'user_name'     => User::operator()->firstOrFail()->formatted_name,
            'event_name'    => 'ticket_status_updated',
            'extra'         => json_encode([
                'old_value' => $statusValue('Open'),
                'new_value' => $statusValue('Closed'),
            ]),
            'ip'            => inet_pton('81.8.12.192'),
            'created_at'    => $time - 86600,
            'updated_at'    => $time - 86600
        ]);

        $addEventWithTimelineEntry([
            'type'          => 1,
            'rel_name'      => 'SALES-03139',
            'rel_id'        => $ticket4,
            'rel_route'     => 'ticket.operator.ticket.show',
            'section'       => 'ticket.ticket',
            'user_id'       => User::operator()->firstOrFail()->id,
            'user_name'     => User::operator()->firstOrFail()->formatted_name,
            'event_name'    => 'ticket_locked',
            'ip'            => inet_pton('81.8.12.192'),
            'created_at'    => $time - 86600,
            'updated_at'    => $time - 86600
        ]);

        $addEventWithTimelineEntry([
            'type'          => 2,
            'rel_name'      => 'SALES-03139',
            'rel_id'        => $ticket4,
            'rel_route'     => 'ticket.operator.ticket.show',
            'section'       => 'ticket.ticket',
            'user_id'       => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->id,
            'user_name'     => User::where('email', 'jane.mason@acme.corp')->firstOrFail()->formatted_name,
            'event_name'    => 'ticket_feedback_rating',
            'extra'         => json_encode([
                'rel' => [
                    [
                        'name'         => FeedbackRating::GOOD->toLanguageVariable(),
                        'name_options' => (new RelNameOptions)
                            ->useLocalisation(true)
                            ->convertToLowercase(true)
                            ->toArray(),
                    ],
                ],
            ]),
            'ip'            => inet_pton('81.8.12.192'),
            'created_at'    => $time - 86400,
            'updated_at'    => $time - 86400
        ]);

        // Ticket 5 - status changed and tags added after the last operator reply.
        $addEventWithTimelineEntry([
            'type'          => 1,
            'rel_name'      => '1354619',
            'rel_id'        => $ticket5,
            'rel_route'     => 'ticket.operator.ticket.show',
            'section'       => 'ticket.ticket',
            'user_id'       => User::operator()->firstOrFail()->id,
            'user_name'     => User::operator()->firstOrFail()->formatted_name,
            'event_name'    => 'ticket_status_updated',
            'extra'         => json_encode([
                'old_value' => $statusValue('Open'),
                'new_value' => $statusValue('Awaiting Reply'),
            ]),
            'ip'            => inet_pton('81.8.12.192'),
            'created_at'    => $time - 6795,
            'updated_at'    => $time - 6795
        ]);

        $addEventWithTimelineEntry([
            'type'          => 1,
            'rel_name'      => '1354619',
            'rel_id'        => $ticket5,
            'rel_route'     => 'ticket.operator.ticket.show',
            'section'       => 'ticket.ticket',
            'user_id'       => User::operator()->firstOrFail()->id,
            'user_name'     => User::operator()->firstOrFail()->formatted_name,
            'event_name'    => 'ticket_tag_added_multiple',
            'extra'         => json_encode([
                'formatted_items' => Tag::formatCollectionForActivityLog(
                    Tag::whereIn('name', ['Feature Request', 'Logged'])->get()
                ),
            ]),
            'ip'            => inet_pton('81.8.12.192'),
            'created_at'    => $time - 6795,
            'updated_at'    => $time - 6795
        ]);

        // Ticket 8 - status changed with the operator reply.
        $addEventWithTimelineEntry([
            'type'          => 1,
            'rel_name'      => '6410385',
            'rel_id'        => $ticket8,
            'rel_route'     => 'ticket.operator.ticket.show',
            'section'       => 'ticket.ticket',
            'user_id'       => User::operator()->firstOrFail()->id,
            'user_name'     => User::operator()->firstOrFail()->formatted_name,
            'event_name'    => 'ticket_status_updated',
            'extra'         => json_encode([
                'old_value' => $statusValue('Open'),
                'new_value' => $statusValue('Awaiting Reply'),
            ]),
            'ip'            => inet_pton('81.8.12.192'),
            'created_at'    => $time - 4195,
            'updated_at'    => $time - 4195
        ]);
    }
}
