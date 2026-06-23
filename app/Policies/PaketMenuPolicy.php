<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\PaketMenu;
use Illuminate\Auth\Access\HandlesAuthorization;

class PaketMenuPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PaketMenu');
    }

    public function view(AuthUser $authUser, PaketMenu $paketMenu): bool
    {
        return $authUser->can('View:PaketMenu');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PaketMenu');
    }

    public function update(AuthUser $authUser, PaketMenu $paketMenu): bool
    {
        return $authUser->can('Update:PaketMenu');
    }

    public function delete(AuthUser $authUser, PaketMenu $paketMenu): bool
    {
        return $authUser->can('Delete:PaketMenu');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:PaketMenu');
    }

    public function restore(AuthUser $authUser, PaketMenu $paketMenu): bool
    {
        return $authUser->can('Restore:PaketMenu');
    }

    public function forceDelete(AuthUser $authUser, PaketMenu $paketMenu): bool
    {
        return $authUser->can('ForceDelete:PaketMenu');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PaketMenu');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PaketMenu');
    }

    public function replicate(AuthUser $authUser, PaketMenu $paketMenu): bool
    {
        return $authUser->can('Replicate:PaketMenu');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PaketMenu');
    }

}