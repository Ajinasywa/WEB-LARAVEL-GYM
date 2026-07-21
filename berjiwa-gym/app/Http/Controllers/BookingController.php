<?php

namespace App\Http\Controllers;

use App\Models\ClassBooking;
use App\Models\ClassSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Trainer;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'class_type' => 'required|string',
            'instructor' => 'required|string',
            'day' => 'required|string',
            'time' => 'required',
            'membership_type' => 'required|string',
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'notes' => 'nullable|string',
        ]);

        // Extract trainer name from instructor field (format: "Name - Specialization")
        $trainerName = explode(' - ', $validated['instructor'])[0];
        
        // Find trainer by name
        $trainer = Trainer::where('name', $trainerName)->first();
        
        if (!$trainer) {
            return back()->with('error', 'Trainer not found')->withInput();
        }

        // Format time to proper MySQL time format
        $time = Carbon::createFromFormat('H:i', $validated['time'])->format('H:i:s');

        // Ensure day is in Indonesian format
        $hari = $validated['day']; // Already in Indonesian from the form

        // Find or create schedule based on form input
        $schedule = ClassSchedule::firstOrCreate(
            [
                'class_name' => $validated['class_type'],
                'day' => $hari,
                'time' => $time,
                'trainer_id' => $trainer->id
            ],
            [
                'capacity' => 30 // Default capacity
            ]
        );

        // Check if user already has a booking for this schedule
        $existingBooking = ClassBooking::where('user_id', Auth::id())
            ->where('schedule_id', $schedule->id)
            ->where('status', 'confirmed')
            ->first();

        if ($existingBooking) {
            return back()->with('error', 'Anda sudah memiliki booking untuk kelas ini')->withInput();
        }

        // Handle file upload
        $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');

        // Create booking
        $booking = new ClassBooking;
        $booking->user_id = Auth::id();
        $booking->schedule_id = $schedule->id;
        $booking->booking_date = now();
        $booking->status = 'confirmed';
        $booking->payment_proof = $paymentProofPath;
        $booking->notes = $validated['notes'] ?? null;
        $booking->save();

        $user = Auth::user();
        $membershipStartDate = now();
        $membershipDuration = 0;

        // Set durasi berdasarkan jenis membership
        switch($request->membership_type) {
            case '1_bulan':
                $membershipDuration = 30;
                break;
            case '3_bulan':
                $membershipDuration = 90;
                break;
            case '7_bulan':
                $membershipDuration = 210;
                break;
        }

        // Jika user sudah memiliki membership aktif, perpanjang dari tanggal berakhir yang ada
        if ($user->membership_end_date && Carbon::parse($user->membership_end_date)->isFuture()) {
            $membershipStartDate = Carbon::parse($user->membership_end_date);
        }

        // Update tanggal membership user
        User::where('id', $user->id)->update([
            'membership_start_date' => $membershipStartDate,
            'membership_end_date' => $membershipStartDate->copy()->addDays($membershipDuration),
            'membership_type' => $request->membership_type
        ]);

        return redirect('/user/dashboard')->with('success', 'Booking berhasil! Membership Anda telah diaktifkan.');
    }

    public function index()
    {
        $user = Auth::user();
        
        // Get upcoming bookings
        $upcomingBookings = ClassBooking::with(['schedule.trainer'])
            ->where('user_id', Auth::id())
            ->where('status', 'confirmed')
            ->whereHas('schedule', function($query) {
                $hariIni = now()->locale('id')->dayName;
                $query->where('day', $hariIni)
                    ->orWhereIn('day', $this->getUpcomingDays());
            })
            ->orderBy('booking_date')
            ->get();

        // Get total registered classes
        $registeredClassCount = ClassBooking::where('user_id', Auth::id())
            ->where('status', 'confirmed')
            ->count();

        // Check membership status
        $membershipActive = $user->membership_end_date && Carbon::parse($user->membership_end_date)->isFuture();

        return view('user.dashboard', compact('upcomingBookings', 'registeredClassCount', 'membershipActive'));
    }

    private function getUpcomingDays()
    {
        $upcomingDays = [];
        for ($i = 1; $i <= 7; $i++) {
            $upcomingDays[] = now()->addDays($i)->locale('id')->dayName;
        }
        return $upcomingDays;
    }
}