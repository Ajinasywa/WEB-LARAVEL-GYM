<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassBooking;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserController extends Controller
{
    private $hariInggris = [
        'Minggu' => 'Sunday',
        'Senin' => 'Monday',
        'Selasa' => 'Tuesday',
        'Rabu' => 'Wednesday',
        'Kamis' => 'Thursday',
        'Jumat' => 'Friday',
        'Sabtu' => 'Saturday'
    ];

    private $hariIndonesia = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu'
    ];

    public function dashboard()
    {
        $user = Auth::user();
        
        // Get upcoming bookings with related data
        $upcomingBookings = ClassBooking::with(['schedule.trainer'])
            ->where('user_id', Auth::id())
            ->where('status', 'confirmed')
            ->whereHas('schedule', function($query) {
                $hariIni = $this->hariIndonesia[now()->format('l')];
                $query->where('day', $hariIni)
                    ->orWhereIn('day', $this->getUpcomingDays());
            })
            ->orderBy('booking_date')
            ->get()
            ->map(function($booking) {
                return [
                    'nama_kelas' => $booking->schedule->class_name,
                    'jadwal' => $booking->schedule->day . ', ' . Carbon::parse($booking->schedule->time)->format('H:i'),
                    'instruktur' => $booking->schedule->trainer->name,
                    'status' => $booking->status
                ];
            });

        // Get total registered classes
        $registeredClassCount = ClassBooking::where('user_id', Auth::id())
            ->where('status', 'confirmed')
            ->count();

        // Check membership status and calculate remaining days
        $membershipActive = false;
        $remainingDays = 0;
        
        // Jika tidak ada kelas mendatang, status membership tidak aktif
        if ($upcomingBookings->isEmpty()) {
            $membershipActive = false;
            $remainingDays = 0;
            
            // Update user's membership status in database
            User::where('id', $user->id)->update([
                'membership_end_date' => null,
                'membership_type' => null
            ]);
        } 
        // Jika ada kelas dan tanggal membership masih valid
        elseif ($user->membership_end_date) {
            $endDate = Carbon::parse($user->membership_end_date);
            if ($endDate->isFuture()) {
                $membershipActive = true;
                $remainingDays = now()->diffInDays($endDate);
            } else {
                $membershipActive = false;
                $remainingDays = 0;
            }
        }

        return view('user.dashboard', compact(
            'upcomingBookings', 
            'registeredClassCount', 
            'membershipActive',
            'remainingDays'
        ));
    }

    private function getUpcomingDays()
    {
        $hariIni = now()->dayOfWeek;
        $upcomingDays = [];
        
        // Get the next 7 days in Indonesian
        for ($i = 1; $i <= 7; $i++) {
            $nextDay = now()->addDays($i)->format('l');
            $upcomingDays[] = $this->hariIndonesia[$nextDay];
        }
        
        return $upcomingDays;
    }
} 