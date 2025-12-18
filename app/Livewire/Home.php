<?php

namespace App\Livewire;

use App\Models\Clinic;
use App\Models\Department;
use App\Models\Doctor;
use Livewire\Component;
use Livewire\WithPagination;

class Home extends Component
{
    use WithPagination;

    public $search = "";
    public $department_id = null;

    public function render()
    {
        $doctors = Doctor::with(["user", "department", "clinic"])
            ->when($this->search, function ($query) {
                $query->whereHas("user", function ($subQuery) {
                    $subQuery->where("name", "like", "%" . $this->search . "%");
                })
                ->orWhere("description", "like", "%" . $this->search . "%");
            })
            ->when($this->department_id, function ($query) {
                $query->where("department_id", $this->department_id);
            })
            ->paginate(10);

        $departments = Department::all();
        $clinics = Clinic::all();

        return view("livewire.home", [
            "doctors" => $doctors,
            "departments" => $departments,
            "clinics" => $clinics,
        ]);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedDepartmentId()
    {
        $this->resetPage();
    }
}

