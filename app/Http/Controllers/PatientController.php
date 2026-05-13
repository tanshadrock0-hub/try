<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\MedicalRecord;
use App\Models\WardAssignment;
use App\Models\Admission;

class PatientController extends Controller
{
    // ──────────────────────────────────────────────
    // TASK 1 — Register and update patient info
    // ──────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = Patient::with(['medicalRecords', 'wardAssignment', 'latestAdmission']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('first_name', 'like', "%$s%")
                  ->orWhere('last_name', 'like', "%$s%")
                  ->orWhere('id', 'like', "%$s%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $patients = Patient::with([
    'latestAdmission',
    'wardAssignment',
    'medicalRecords'
])->paginate(10);

        $allPatients = Patient::with([
    'latestAdmission',
    'wardAssignment',
    'medicalRecords'
])->get();

        $patientJson = $allPatients->map(function ($p) {
            return [
                'id'                => $p->id,
                'first_name'        => $p->first_name,
                'last_name'         => $p->last_name,
                'full_name'         => $p->full_name,
                'date_of_birth'     => $p->date_of_birth ? $p->date_of_birth->format('Y-m-d') : '',
                'age'               => $p->age,
                'gender'            => $p->gender,
                'phone'             => $p->phone,
                'email'             => $p->email,
                'address'           => $p->address,
                'emergency_contact' => $p->emergency_contact,
                'emergency_phone'   => $p->emergency_phone,
                'blood_type'        => $p->blood_type,
                'status'            => $p->status,
            ];
        })->values();

        $counts = [
            'total'      => Patient::count(),
            'admitted'   => Patient::where('status', 'Admitted')->count(),
            'discharged' => Patient::where('status', 'Discharged')->count(),
            'beds'       => WardAssignment::where('status', 'Available')->count(),
        ];

        $wards = ['Ward A', 'Ward B', 'Ward C', 'ICU', 'Pediatrics Ward', 'Maternity Ward'];
        $departments = ['Emergency', 'Cardiology', 'Pediatrics', 'Orthopedics', 'Neurology', 'General Medicine'];

        return view('patients.index', compact(
            'patients', 'allPatients', 'patientJson', 'counts', 'wards', 'departments'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'date_of_birth' => 'required|date',
            'gender'        => 'required|string',
        ]);

        Patient::create($request->only([
            'first_name', 'last_name', 'date_of_birth', 'gender',
            'phone', 'email', 'address', 'emergency_contact',
            'emergency_phone', 'blood_type', 'status'
        ]));

        return redirect()->route('patients.index')->with('success', 'Patient registered successfully.');
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $request->validate([
            'first_name'    => 'required|string|max:100',
            'last_name'     => 'required|string|max:100',
            'date_of_birth' => 'required|date',
            'gender'        => 'required|string',
        ]);

        $patient->update($request->only([
            'first_name', 'last_name', 'date_of_birth', 'gender',
            'phone', 'email', 'address', 'emergency_contact',
            'emergency_phone', 'blood_type', 'status'
        ]));

        return redirect()->route('patients.index')->with('success', 'Patient updated successfully.');
    }

    public function destroy($id)
    {
        Patient::findOrFail($id)->delete();
        return redirect()->route('patients.index')->with('success', 'Patient removed.');
    }

    // ──────────────────────────────────────────────
    // TASK 2 — Maintain patient medical records
    // ──────────────────────────────────────────────

    public function storeMedicalRecord(Request $request, $id)
    {
        $request->validate([
            'diagnosis'        => 'required|string',
            'attending_doctor' => 'required|string',
            'record_date'      => 'required|date',
        ]);

        MedicalRecord::create([
            'patient_id'       => $id,
            'diagnosis'        => $request->diagnosis,
            'notes'            => $request->notes,
            'attending_doctor' => $request->attending_doctor,
            'record_date'      => $request->record_date,
            'prescription'     => $request->prescription,
        ]);

        return redirect()->route('patients.index')->with('success', 'Medical record added.');
    }

    public function destroyMedicalRecord($id)
    {
        MedicalRecord::findOrFail($id)->delete();
        return redirect()->route('patients.index')->with('success', 'Medical record removed.');
    }

    // ──────────────────────────────────────────────
    // TASK 3 — Assign patients to wards and beds
    // ──────────────────────────────────────────────

    public function assignWard(Request $request, $id)
    {
        $request->validate([
            'ward' => 'required|string',
            'bed'  => 'required|string',
        ]);

        WardAssignment::updateOrCreate(
            ['patient_id' => $id],
            ['ward' => $request->ward, 'bed' => $request->bed, 'status' => 'Occupied']
        );

        return redirect()->route('patients.index')->with('success', 'Ward assigned successfully.');
    }

    // ──────────────────────────────────────────────
    // TASK 4 — Track admission and discharge
    // ──────────────────────────────────────────────

    public function admit(Request $request, $id)
    {
        $request->validate([
            'admission_date'   => 'required|date',
            'attending_doctor' => 'required|string',
            'department'       => 'required|string',
        ]);

        Admission::create([
            'patient_id'       => $id,
            'admission_date'   => $request->admission_date,
            'attending_doctor' => $request->attending_doctor,
            'department'       => $request->department,
            'reason'           => $request->reason,
            'status'           => 'Admitted',
        ]);

        Patient::findOrFail($id)->update(['status' => 'Admitted']);

        return redirect()->route('patients.index')->with('success', 'Patient admitted.');
    }

    public function discharge(Request $request, $id)
    {
        $admission = Admission::where('patient_id', $id)
                              ->where('status', 'Admitted')
                              ->latest()->first();

        if ($admission) {
            $admission->update([
                'discharge_date' => now()->toDateString(),
                'status'         => 'Discharged',
            ]);
        }

        Patient::findOrFail($id)->update(['status' => 'Discharged']);

        // Free the bed
        WardAssignment::where('patient_id', $id)->update(['status' => 'Available']);

        return redirect()->route('patients.index')->with('success', 'Patient discharged.');
    }

    // Live search API for autocomplete
    public function search(Request $request)
    {
        $q = $request->get('q', '');
        $results = Patient::where('first_name', 'like', "%$q%")
            ->orWhere('last_name', 'like', "%$q%")
            ->limit(8)
            ->get()
            ->map(fn($p) => [
                'id'        => $p->id,
                'full_name' => $p->full_name,
                'status'    => $p->status,
                'initials'  => $p->initials,
            ]);

        return response()->json($results);
    }
}