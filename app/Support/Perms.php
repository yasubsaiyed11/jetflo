<?php
namespace App\Support;
use App\Models\User;

/** Controls who may manage customer valves, alerts and maintenance. Super Admin always can; Limited Admin only if granted. */
class Perms
{
    public static function canManageValves(?User $u): bool
    {
        if (!$u) return false;
        if ($u->role === 'super_admin') return true;
        if ($u->role === 'limited_admin') return (bool) $u->can_manage_valves;
        return false;
    }
}
