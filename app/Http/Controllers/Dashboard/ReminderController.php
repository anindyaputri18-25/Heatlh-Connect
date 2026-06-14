<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReminderImunisasi;

class ReminderController extends Controller
{
    public function index()
    {
        $reminders = ReminderImunisasi::all();
        return view('dashboard.reminder.index', compact('reminders'));
    }

    public function create()
    {
        return view('dashboard.reminder.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_anak' => 'required|string|max:255',
            'jenis_imunisasi' => 'required|string|max:255',
            'tanggal_jadwal' => 'required|date',
            'status_reminder' => 'required|string|in:Pending,Terkirim',
        ]);

        ReminderImunisasi::create($validated);

        return redirect()->route('dashboard.reminder.index')
            ->with('success', 'Reminder berhasil disimpan.');
    }

    public function edit(ReminderImunisasi $reminder)
    {
        return view('dashboard.reminder.edit', compact('reminder'));
    }

    public function update(Request $request, ReminderImunisasi $reminder)
    {
        $validated = $request->validate([
            'nama_anak' => 'required|string|max:255',
            'jenis_imunisasi' => 'required|string|max:255',
            'tanggal_jadwal' => 'required|date',
            'status_reminder' => 'required|string|in:Pending,Terkirim',
        ]);

        $reminder->update($validated);

        return redirect()->route('dashboard.reminder.index')
            ->with('success', 'Reminder berhasil diupdate.');
    }

    public function destroy(ReminderImunisasi $reminder)
    {
        $reminder->delete();
        return redirect()->route('dashboard.reminder.index')
            ->with('success', 'Reminder berhasil dihapus.');
    }
}
