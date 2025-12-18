<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WorkTime;
use App\Models\Secretary;
use App\Models\Doctor;
use App\Models\Clinic;

class WorkTimePolicy
{
    /**
     * أي مستخدم يمكنه عرض أوقات العمل.
     */
    public function viewAny(?User $user)
    {
        return true;
    }

    public function view(?User $user, WorkTime $workTime)
    {
        return true;
    }

    /**
     * فقط الطبيب أو السكرتير المرتبط يمكنهم الإنشاء.
     */
    public function create(User $user, $entityType, $entityId)
    {
        if ($entityType === 'doctor') {
            // الطبيب نفسه
            if ($user->hasRole('doctor') && $user->doctor && $user->doctor->id == $entityId) {
                return true;
            }
            // السكرتيرة المرتبطة بهذا الطبيب
            if ($user->hasRole('secretary') && $user->secretary && $user->secretary->doctor_id == $entityId) {
            return true;
        }
        }
        if ($entityType === 'clinic') {
            // الطبيب صاحب العيادة
            $clinic = Clinic::find($entityId);
            if ($user->hasRole('doctor') && $user->doctor && $clinic && $clinic->doctor_id == $user->doctor->id) {
                return true;
            }
            // السكرتيرة المرتبطة بهذه العيادة
            if ($user->hasRole('secretary') && $user->secretary && $user->secretary->clinic_id == $entityId) {
            return true;
        }
        }
        return false;
    }

    /**
     * فقط الطبيب أو السكرتير المرتبط يمكنهم التعديل/الحذف.
     */
    public function update(User $user, WorkTime $workTime)
    {
        return $this->checkOwner($user, $workTime);
    }

    public function delete(User $user, WorkTime $workTime)
    {
        return $this->checkOwner($user, $workTime);
    }

    /**
     * دالة مساعدة لفحص الملكية.
     */
    protected function checkOwner(User $user, WorkTime $workTime)
    {
        if ($workTime->entity_type === 'doctor') {
            if ($user->hasRole('doctor') && $user->doctor && $user->doctor->id == $workTime->entity_id) {
            return true;
        }
            if ($user->hasRole('secretary') && $user->secretary && $user->secretary->doctor_id == $workTime->entity_id) {
            return true;
        }
        }
        if ($workTime->entity_type === 'clinic') {
            $clinic = Clinic::find($workTime->entity_id);
            if ($user->hasRole('doctor') && $user->doctor && $clinic && $clinic->doctor_id == $user->doctor->id) {
                return true;
            }
            if ($user->hasRole('secretary') && $user->secretary && $user->secretary->clinic_id == $workTime->entity_id) {
            return true;
            }
        }
        return false;
    }
}
