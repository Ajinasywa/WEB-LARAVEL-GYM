<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trainer;
use App\Models\Content;
use App\Models\ClassSchedule;
use App\Models\Membership;
use App\Models\User;
use App\Models\ClassBooking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    public function dashboard()
    {
        $totalMembers = User::count();
        $activeBookings = ClassBooking::whereIn('status', ['confirmed', 'active'])->count();
        $totalClasses = ClassSchedule::count();
        $totalTrainers = Trainer::count();

        $recentBookings = ClassBooking::with(['user', 'schedule'])
            ->latest()
            ->take(5)
            ->get();

        $todaySchedule = ClassSchedule::with('trainer')
            ->where('day', Carbon::now()->format('l'))
            ->get();

        return view('admin.dashboard', compact(
            'totalMembers',
            'activeBookings',
            'totalClasses',
            'totalTrainers',
            'recentBookings',
            'todaySchedule'
        ));
    }

    public function editTrainers()
    {
        $trainers = Trainer::all();
        return view('admin.content.edit-trainers', compact('trainers'));
    }

    public function storeTrainer(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'specialization' => 'required|string',
            'experience' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('photo');
        
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('trainers', 'public');
        }

        Trainer::create($data);

        return redirect()->route('admin.content.trainers')->with('success', 'Trainer berhasil ditambahkan');
    }

    public function updateTrainer(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'specialization' => 'required|string',
            'experience' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $trainer = Trainer::findOrFail($id);
        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($trainer->photo) {
                Storage::disk('public')->delete($trainer->photo);
            }
            $data['photo'] = $request->file('photo')->store('trainers', 'public');
        }

        $trainer->update($data);

        return redirect()->route('admin.content.trainers')->with('success', 'Data trainer berhasil diperbarui');
    }

    public function deleteTrainer($id)
    {
        $trainer = Trainer::findOrFail($id);
        
        // Delete photo if exists
        if ($trainer->photo) {
            Storage::disk('public')->delete($trainer->photo);
        }
        
        $trainer->delete();

        return redirect()->route('admin.content.trainers')->with('success', 'Trainer berhasil dihapus');
    }

    public function editSchedule()
    {
        $schedules = ClassSchedule::with('trainer')->get();
        $trainers = Trainer::all();
        return view('admin.content.edit-schedule', compact('schedules', 'trainers'));
    }

    public function storeSchedule(Request $request)
    {
        $request->validate([
            'class_name' => 'required',
            'trainer_id' => 'required|exists:trainers,id',
            'day' => 'required',
            'time' => 'required',
            'capacity' => 'required|numeric|min:1',
        ]);

        ClassSchedule::create($request->all());

        return redirect()->back()->with('success', 'Jadwal baru berhasil ditambahkan');
    }

    public function updateSchedule(Request $request, $id)
    {
        $request->validate([
            'class_name' => 'required',
            'trainer_id' => 'required|exists:trainers,id',
            'day' => 'required',
            'time' => 'required',
            'capacity' => 'required|numeric|min:1',
        ]);

        $schedule = ClassSchedule::findOrFail($id);
        $schedule->update($request->all());

        return redirect()->back()->with('success', 'Jadwal berhasil diperbarui');
    }

    public function deleteSchedule($id)
    {
        $schedule = ClassSchedule::findOrFail($id);
        $schedule->delete();

        return redirect()->back()->with('success', 'Jadwal berhasil dihapus');
    }
} 