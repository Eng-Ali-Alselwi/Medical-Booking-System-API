<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BookingPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isDoctor() || $user->isSecretary() || $user->isPatient();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || $user->id === $booking->patient_id || ($user->isDoctor() && $user->id === $booking->doctor->user_id) || ($user->isSecretary() && $user->id === $booking->doctor->secretary->user_id);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isPatient() || $user->isSecretary();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Booking $booking): bool
    {
        // Admins can update any booking
        if ($user->isAdmin()) {
            return true;
        }

        // Doctors can update their own bookings
        if ($user->isDoctor() && $user->id === $booking->doctor->user_id) {
            return true;
        }

        // Secretaries can update bookings for their assigned doctor
        if ($user->isSecretary() && $user->id === $booking->doctor->secretary->user_id) {
            return true;
        }

        // Patients can update their own bookings if not treated or canceled
        if ($user->isPatient() && $user->id === $booking->patient_id) {
            return !$booking->is_treated && !$booking->canceled_by_doctor;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model (cancel booking).
     */
    public function delete(User $user, Booking $booking): bool
    {
        // Admins can delete any booking
        if ($user->isAdmin()) {
            return true;
        }

        // Doctors can cancel their own bookings
        if ($user->isDoctor() && $user->id === $booking->doctor->user_id) {
            return !$booking->is_treated && !$booking->canceled_by_doctor;
        }

        // Secretaries can cancel bookings for their assigned doctor
        if ($user->isSecretary() && $user->id === $booking->doctor->secretary->user_id) {
            return !$booking->is_treated && !$booking->canceled_by_doctor;
        }

        // Patients can cancel their own bookings if not treated or canceled
        if ($user->isPatient() && $user->id === $booking->patient_id) {
            return !$booking->is_treated && !$booking->canceled_by_doctor;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Booking $booking): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Booking $booking): bool
    {
        return $user->isAdmin();
    }
}

