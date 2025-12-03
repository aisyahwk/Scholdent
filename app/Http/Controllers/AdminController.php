<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Scholarship;
use App\Models\Registrant;
use App\Models\Contact;

class AdminController extends Controller
{
    public function dashboard()
    {
        // CARD DATA
        $totalUsers        = User::count();
        $totalScholarship  = Scholarship::count();
        $totalRegistrants  = Registrant::count();
        $totalMessages     = Contact::count();

        // LIST TERBARU
        $latestMessages = Contact::with('user')->latest()->take(5)->get();
        $latestRegistrants = Registrant::with(['user', 'scholarship'])
                                ->latest()
                                ->take(5)
                                ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalScholarship',
            'totalRegistrants',
            'totalMessages',
            'latestMessages',
            'latestRegistrants'
        ));
    }
    

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);

        $registrant = Registrant::findOrFail($id);
        $registrant->status = $request->status;
        $registrant->status_updated_at = now();
        $registrant->save();

        return redirect()->back()->with('success', 'Status pendaftar berhasil diperbarui!');
    }

}
