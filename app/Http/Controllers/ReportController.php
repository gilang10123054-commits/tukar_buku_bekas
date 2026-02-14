<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'reported_user_id' => 'nullable|exists:users,id',
            'reported_identifier' => 'nullable|string',
        ]);

        $reportedUserId = $request->reported_user_id;

        // Jika user ID tidak dikirim langsung, coba cari berdasarkan identifier (email/nama)
        if (!$reportedUserId && $request->filled('reported_identifier')) {
            $user = \App\Models\User::where('email', $request->reported_identifier)
                        ->orWhere('name', $request->reported_identifier)
                        ->first();
            
            if ($user) {
                $reportedUserId = $user->id;
            }
        }

        Report::create([
            'user_id' => Auth::id(), 
            'reported_user_id' => $reportedUserId,
            'subject' => $request->subject,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil dikirim. Kami akan meninjaunya segera.');
    }

    public function index()
    {
        $reports = Report::with(['user', 'reportedUser'])->latest()->paginate(10);
        return view('admin.admin_reports', compact('reports'));
    }
}
