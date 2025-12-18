<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => new UserResource($this->whenLoaded('user')),
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'clinic' => new ClinicResource($this->whenLoaded('clinic')),
            'years_experience' => $this->years_experience,
            'description' => $this->description,
            'amount' => $this->amount,
            'num_patients' => $this->num_patients,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'average_rating' => $this->average_rating,
            'total_ratings' => $this->total_ratings,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

