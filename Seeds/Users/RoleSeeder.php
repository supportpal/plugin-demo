<?php declare(strict_types=1);

namespace Addons\Plugins\Demo\Seeds\Users;

use App\Modules\Core\Controllers\Database\Seed\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

use function array_diff;
use function array_keys;
use function count;
use function implode;
use function now;
use function sprintf;

class RoleSeeder extends Seeder
{
    /**
     * Core permissions granted to the limited role: module slug => permission descriptions. IDs differ between
     * installs and change when a permission is replaced (6.2.0 replaced "organisation" and "update.ticket" with
     * granular permissions), so they must not be hardcoded.
     */
    private const PERMISSIONS = [
        'User'        => [
            'organisation_view',
            'organisation_add',
            'organisation_edit',
            'organisation_delete',
            'organisation_merge',
            'user_view',
            'user_add',
            'user_edit',
            'user_merge',
        ],
        'Ticket'      => [
            'ticket_view',
            'ticket_add',
            'ticket_feedback',
            'ticket_brand',
            'ticket_user',
            'ticket_department',
            'ticket_status',
            'ticket_close',
            'ticket_lock',
            'ticket_priority',
            'ticket_subject',
            'ticket_cc',
            'ticket_assignment_add',
            'ticket_assignment_remove',
            'ticket_tag_update',
            'ticket_customfield',
            'ticket_slaplan',
            'ticket_merge',
            'ticket_link',
            'ticket_macro',
            'ticket_followup',
            'ticket_split',
            'ticket_restore',
            'ticket_reply_add',
            'ticket_note_add',
            'ticket_forward_add',
            'ticket_message_own_edit',
            'ticket_message_own_remove',
            'ticket_message_any_edit',
            'ticket_message_any_remove',
            'ticket_pin',
        ],
        'Selfservice' => [
            'article',
            'category',
            'comment',
            'tag',
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $id = DB::table('role')->insertGetId([
            'name'        => 'Support Operator',
            'slug'        => 'administrator',
            'description' => 'Limited permissions',
            'created_at'  => now()->getTimestamp(),
            'updated_at'  => now()->getTimestamp(),
        ]);

        // Limited permissions
        foreach ($this->permissionIds() as $permission) {
            DB::table('permission_role')->insert([
                'permission_id' => $permission,
                'role_id'       => $id
            ]);
        }
    }

    /**
     * @return int[]
     */
    private function permissionIds(): array
    {
        $ids = [];
        foreach (self::PERMISSIONS as $module => $descriptions) {
            /** @var array<string, int|string> $found */
            $found = DB::table('permission')
                ->join('module', 'module.id', '=', 'permission.module_id')
                ->where('module.slug', $module)
                ->whereNull('permission.plugin_id')
                ->whereIn('permission.description', $descriptions)
                ->pluck('permission.id', 'permission.description')
                ->all();

            // Fail loudly rather than seed a role that is silently missing permissions.
            $missing = array_diff($descriptions, array_keys($found));
            if (count($missing) > 0) {
                throw new RuntimeException(sprintf('Unable to find %s permissions: %s', $module, implode(', ', $missing)));
            }

            foreach ($found as $permissionId) {
                $ids[] = (int) $permissionId;
            }
        }

        return $ids;
    }
}
