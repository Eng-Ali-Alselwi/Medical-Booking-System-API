<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ClinicListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'doctor_id' => $this->doctor_id,
            'name' => $this->name,
            'address' => $this->address,
            'phone' => $this->phone,
            'bank_account' => $this->bank_account,
            'description' => $this->description,
            'logo_url' => $this->logo ? asset('storage/' . $this->logo) : null,
            'doctor' => [
                'id' => $this->doctor->id,
                'name' => $this->doctor->user->name,
                'email' => $this->doctor->user->email,
                'phone' => $this->doctor->user->phone,
                'is_banned' => !is_null($this->doctor->user->deleted_at),
            ],
            'department' => [
                'id' => $this->department->id,
                'name' => $this->department->name,
            ],
        ];
    }
} 