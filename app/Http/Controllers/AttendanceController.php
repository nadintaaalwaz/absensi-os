<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function employees()
    {
        return Employee::orderBy('name')->get(['id', 'code', 'name', 'site']);
    }

    public function index(Request $request)
    {
        return Attendance::with('employee')
            ->when($request->date, fn ($q, $d) => $q->whereDate('date', $d))
            ->when($request->site, fn ($q, $s) => $q->whereHas('employee', fn ($e) => $e->where('site', $s)))
            ->orderByDesc('date')
            ->orderByDesc('check_in')
            ->get()
            ->map(fn ($a) => [
                'id'        => $a->id,
                'code'      => $a->employee->code,
                'name'      => $a->employee->name,
                'site'      => $a->employee->site,
                'date'      => $a->date->format('Y-m-d'),
                'check_in'  => $this->hm($a->check_in),
                'check_out' => $a->check_out ? $this->hm($a->check_out) : null,
            ]);
    }

    public function checkIn(Request $request)
    {
        $employee = $this->findEmployee($request);
        $now = now();

        $existing = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $now->toDateString())
            ->first();

        if ($existing) {
            return $this->fail("{$employee->name} sudah absen masuk hari ini pukul {$this->hm($existing->check_in)}.");
        }

        try {
            Attendance::create([
                'employee_id' => $employee->id,
                'date'        => $now->toDateString(),
                'check_in'    => $now->format('H:i:s'),
            ]);
        } catch (QueryException $e) {
            return $this->fail("{$employee->name} sudah absen masuk hari ini.");
        }

        return response()->json([
            'message' => "Absen masuk berhasil: {$employee->name} pukul {$now->format('H:i')} WIB.",
        ]);
    }

    public function checkOut(Request $request)
    {
        $employee = $this->findEmployee($request);
        $now = now();

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $now->toDateString())
            ->first();

        if (! $attendance) {
            return $this->fail("{$employee->name} belum absen masuk hari ini, jadi belum bisa absen pulang.");
        }

        if ($attendance->check_out) {
            return $this->fail("{$employee->name} sudah absen pulang hari ini pukul {$this->hm($attendance->check_out)}.");
        }

        $attendance->update(['check_out' => $now->format('H:i:s')]);

        return response()->json([
            'message' => "Absen pulang berhasil: {$employee->name} pukul {$now->format('H:i')} WIB.",
        ]);
    }

    private function findEmployee(Request $request): Employee
    {
        $data = $request->validate(
            ['employee_id' => 'required|exists:employees,id'],
            [
                'employee_id.required' => 'Pilih karyawan terlebih dahulu.',
                'employee_id.exists'   => 'Karyawan tidak ditemukan.',
            ]
        );

        return Employee::findOrFail($data['employee_id']);
    }

    private function fail(string $message)
    {
        return response()->json(['message' => $message], 422);
    }

    private function hm($time): string
    {
        return substr($time, 0, 5);
    }
}