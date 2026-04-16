<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Permohonan;

class PermohonanPolicy
{
    private function isStaff(User $user): bool
    {
        return $user->role !== 'participant';
    }

    /**
     * Determine if the user can view the permohonan
     */
    public function view(User $user, Permohonan $permohonan): bool
    {
        // Staff roles can view all permohonan
        if ($this->isStaff($user)) {
            return true;
        }

        // Participants can only view their own
        return $user->id === $permohonan->user_id;
    }

    /**
     * Determine if the user can create a permohonan
     */
    public function create(User $user): bool
    {
        return $user->role === 'participant';
    }

    /**
     * Determine if the user can update the permohonan
     */
    public function update(User $user, Permohonan $permohonan): bool
    {
        // Staff roles can update all permohonan
        if ($this->isStaff($user)) {
            return true;
        }

        // Participants can update their own draft or initial application rework submission.
        return $user->id === $permohonan->user_id
            && ($permohonan->status === 'Draf' || $permohonan->is_initial_application_rework);
    }

    /**
     * Determine if the user can delete the permohonan
     */
    public function delete(User $user, Permohonan $permohonan): bool
    {
        // Staff roles can delete all permohonan
        if ($this->isStaff($user)) {
            return true;
        }

        // Participants can only delete their own if still in Draf status
        return $user->id === $permohonan->user_id && $permohonan->status === 'Draf';
    }
}
