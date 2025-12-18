<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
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
            'doctor' => new DoctorResource($this->whenLoaded('doctor')),
            'patient' => new UserResource($this->whenLoaded('patient')),
            'clinic' => new ClinicResource($this->whenLoaded('clinic')),
            'booking_date' => $this->booking_date,
            'examination_date' => $this->examination_date,
            'payment_date' => $this->payment_date,
            'payment_type' => $this->payment_type,
            'is_confirmed' => $this->is_confirmed,
            'is_treated' => $this->is_treated,
            'canceled_by_doctor' => $this->canceled_by_doctor,
            'depositor_name' => $this->depositor_name,
            'bank_account_number' => $this->bank_account_number,
            'retriever_name' => $this->retriever_name,
            'retriever_account' => $this->retriever_account,
            'status' => $this->status,
            'status_arabic' => $this->status_arabic,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

