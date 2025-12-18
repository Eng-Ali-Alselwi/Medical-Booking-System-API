<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Absence;
use App\Models\Doctor;
use Illuminate\Auth\Access\HandlesAuthorization;

class AbsencePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any absences.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['doctor', 'admin', 'secretary']);
    }

    /**
     * Determine whether the user can view the absence.
     */
    public function view(User $user, Absence $absence): bool
    {
        // Admin can view all absences
        if ($user->hasRole('admin')) {
            return true;
        }

        // Doctor can view their own absences
        if ($user->hasRole('doctor') && $user->doctor && $absence->doctor_id === $user->doctor->id) {
            return true;
        }

        // Secretary can view absences of doctors they work with
        if ($user->hasRole('secretary') && $user->secretary) {
            return $absence->doctor_id === $user->secretary->doctor_id;
        }

        return false;
    }

    /**
     * Determine whether the user can create absences.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('doctor') && $user->doctor;
    }

    /**
     * Determine whether the user can update the absence.
     */
    public function update(User $user, Absence $absence): bool
    {
        // Admin can update all absences
        if ($user->hasRole('admin')) {
            return true;
        }

        // Doctor can update their own absences
        if ($user->hasRole('doctor') && $user->doctor && $absence->doctor_id === $user->doctor->id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the absence.
     */
    public function delete(User $user, Absence $absence): bool
    {
        // Admin can delete all absences
        if ($user->hasRole('admin')) {
            return true;
        }

        // Doctor can delete their own absences
        if ($user->hasRole('doctor') && $user->doctor && $absence->doctor_id === $user->doctor->id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the absence.
     */
    public function restore(User $user, Absence $absence): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can permanently delete the absence.
     */
    public function forceDelete(User $user, Absence $absence): bool
    {
        return $user->hasRole('admin');
    }
}
