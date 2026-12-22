<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Walks the referral tree (users.ref_id) breadth-first for a root user,
 * up to a fixed number of affiliate levels.
 *
 * - One query per level (no N+1 per user).
 * - Deduplicates users and stops on circular referral data.
 * - Skips the root user itself and missing/invalid ids.
 *
 * @return array<int, array{level:int, name:?string, email:?string, ocn_id:?string}>
 *         Keyed by downline user id.
 */
class DownlineService
{
    public const MAX_LEVELS = 10;

    public function build(int $rootUserId, int $maxLevel = self::MAX_LEVELS): array
    {
        $downline = [];
        if ($rootUserId <= 0) {
            return $downline;
        }

        $maxLevel = max(1, min(self::MAX_LEVELS, $maxLevel));
        $visited  = [$rootUserId => true];
        $frontier = [$rootUserId];

        for ($level = 1; $level <= $maxLevel && !empty($frontier); $level++) {
            $members = DB::table('users')
                ->whereIn('ref_id', $frontier)
                ->select('id', 'name', 'email', 'ocn_id')
                ->get();

            $next = [];
            foreach ($members as $member) {
                $id = (int) $member->id;
                if ($id <= 0 || isset($visited[$id])) {
                    continue;
                }

                $visited[$id] = true;
                $downline[$id] = [
                    'level'  => $level,
                    'name'   => $member->name ?? null,
                    'email'  => $member->email ?? null,
                    'ocn_id' => $member->ocn_id ?? null,
                ];
                $next[] = $id;
            }

            $frontier = $next;
        }

        return $downline;
    }
}
