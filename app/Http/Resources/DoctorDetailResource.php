<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DoctorDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'name' => $this->user ? $this->user->name : null,
            'email' => $this->user ? $this->user->email : null,
            'phone' => $this->user ? $this->user->phone : null,
            'description' => $this->description,
            'years_experience' => $this->years_experience,
            'amount' => $this->amount,
            'image_url' => $this->image ? asset('storage/' . $this->image) : null,
            'deleted_at' => $this->user ? $this->user->deleted_at : null,
            'is_banned' => $this->user ? !is_null($this->user->deleted_at) : false,
            'department' => $this->department ? [
                'id' => $this->department->id,
                'name' => $this->department->name,
            ] : null,
            'clinic' => $this->clinic ? [
                'id' => $this->clinic->id,
                'name' => $this->clinic->name,
                'address' => $this->clinic->address,
                'phone' => $this->clinic->phone,
                'logo_url' => $this->clinic->logo ? asset('storage/' . $this->clinic->logo) : null,
            ] : null,
        ];
    }
} 