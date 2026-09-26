<?php

namespace App\Policies;

use App\Models\User;

/** Global settings (contact details, analytics, SEO defaults) are admin-only. */
class SiteSettingPolicy
{
    public function update(User $user): bool
    {
        return $user->isAdmin();
    }
}
