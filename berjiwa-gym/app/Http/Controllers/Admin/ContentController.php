<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Content;
use App\Models\ClassSchedule;
use App\Models\Membership;
use App\Models\Trainer;
use App\Models\User;
use App\Models\ClassBooking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    public function editHome()
    {
        $content = Content::where('page', 'home')->first();
        return view('admin.content.edit-home', compact('content'));
    }

    public function updateHome(Request $request)
    {
        $request->validate([
            'hero_title' => 'required',
            'hero_description' => 'required',
            'about_title' => 'required',
            'about_description' => 'required',
        ]);

        Content::updateOrCreate(
            ['page' => 'home'],
            [
                'data' => [
                    'hero' => [
                        'title' => $request->hero_title,
                        'description' => $request->hero_description,
                    ],
                    'about' => [
                        'title' => $request->about_title,
                        'description' => $request->about_description,
                    ]
                ]
            ]
        );

        return redirect()->back()->with('success', 'Konten halaman utama berhasil diperbarui');
    }

    public function editMembership()
    {
        $memberships = Membership::all();
        return view('admin.content.edit-membership', compact('memberships'));
    }

    public function storeMembership(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
            'features' => 'required|array',
            'features.*' => 'required|string'
        ]);

        Membership::create([
            'name' => $request->name,
            'price' => $request->price,
            'duration' => $request->duration,
            'features' => $request->features
        ]);

        return redirect()->route('admin.content.membership')->with('success', 'Paket membership berhasil ditambahkan');
    }

    public function updateMembership(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
            'features' => 'required|array',
            'features.*' => 'required|string'
        ]);

        $membership = Membership::findOrFail($id);
        $membership->update([
            'name' => $request->name,
            'price' => $request->price,
            'duration' => $request->duration,
            'features' => $request->features
        ]);

        return redirect()->route('admin.content.membership')->with('success', 'Paket membership berhasil diperbarui');
    }

    public function deleteMembership($id)
    {
        $membership = Membership::findOrFail($id);
        $membership->delete();

        return redirect()->route('admin.content.membership')->with('success', 'Paket membership berhasil dihapus');
    }

    public function editSchedule()
    {
        $schedules = ClassSchedule::with('trainer')->get();
        $trainers = Trainer::all();
        return view('admin.content.edit-schedule', compact('schedules', 'trainers'));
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

    public function deleteSchedule($id)
    {
        $schedule = ClassSchedule::findOrFail($id);
        $schedule->delete();

        return redirect()->back()->with('success', 'Jadwal berhasil dihapus');
    }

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

        // Mapping hari dalam bahasa Inggris ke Indonesia
        $dayMapping = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];

        // Mendapatkan nama hari ini dalam bahasa Indonesia
        $todayInIndonesian = $dayMapping[Carbon::now()->format('l')];

        // Mengambil jadwal untuk hari ini
        $todaySchedule = ClassSchedule::with('trainer')
            ->where('day', $todayInIndonesian)
            ->orderBy('time')
            ->get()
            ->map(function($schedule) {
                $schedule->is_full = $schedule->booked_count >= $schedule->capacity;
                return $schedule;
            });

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

    public function updateTrainers(Request $request)
    {
        $request->validate([
            'trainers.*.name' => 'required',
            'trainers.*.specialization' => 'required',
            'trainers.*.experience' => 'required',
            'trainers.*.photo' => 'nullable|image|max:2048',
        ]);

        foreach ($request->trainers as $id => $data) {
            $trainer = Trainer::findOrNew($id);
            $trainer->name = $data['name'];
            $trainer->specialization = $data['specialization'];
            $trainer->experience = $data['experience'];

            if (isset($data['photo']) && $data['photo']->isValid()) {
                $path = $data['photo']->store('trainers', 'public');
                $trainer->photo = $path;
            }

            $trainer->save();
        }

        return redirect()->back()->with('success', 'Data trainer berhasil diperbarui');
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

    public function showBookingDetail($id)
    {
        $booking = \App\Models\ClassBooking::with(['user', 'schedule.trainer'])->findOrFail($id);
        return view('admin.content.booking-detail', compact('booking'));
    }
} 