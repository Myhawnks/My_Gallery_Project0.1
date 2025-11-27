<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Models\Complaint;
use App\Models\User;
use App\Notifications\ComplaintStatusChanged;

class ComplaintController extends Controller
{
    public function index() 
    {
        $residentId = Auth::user()->resident->id ?? null;
        $complaints = Complaint::when(Auth::user()->role_id == \App\Models\Role::ROLE_USER, function ($query) use ($residentId) {
            $query->where('resident_id', $residentId);
        })->paginate(5);
        return view('pages.complaint.index', compact('complaints',));
    }

    public function create() 
    {
        $resident = Auth::user()->resident;
        if (!$resident) {
            return redirect('/complaint')->with('error', 'Akun anda belum terhubung data penduduk manapun.');
        }

        return view('pages.complaint.create');
    }

    public function store(Request $request) 
    {
        $request->validate([
            'title' => ['required', 'min:3', 'max:100'],
            'content' => ['required', 'min:3', 'max:1000'],
            'photo_proof' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        $resident = Auth::user()->resident;

        if (!$resident) {
            return redirect('/complaint')->with('error', 'Akun anda belum terhubung data penduduk manapun.');
        }

        $complaint = new Complaint();
        $complaint->resident_id = $resident->id;
        $complaint->title = $request->input('title');
        $complaint->content = $request->input('content');

        if ($request->hasFile('photo_proof')) 
        {
            $filePath = $request->file('photo_proof')->store('public/uploads');
            $complaint->photo_proof = $filePath;
        }

        $complaint->save();

        return redirect('/complaint')->with('success', 'Berhasil Membuat Aduan.');
    }

    public function edit($id) 
    {
        $complaint = Complaint::findOrFail($id);
        return view('pages.complaint.edit', compact('complaint'));
    }

    public function update(Request $request, $id) 
    {
        $request->validate([
            'title' => ['required', 'min:3', 'max:100'],
            'content' => ['required', 'min:3', 'max:1000'],
            'photo_proof' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        $resident = Auth::user()->resident;
        if (!$resident) {
            return redirect('/complaint')->with('error', 'Akun anda belum terhubung data penduduk manapun.');
        }

        $complaint = Complaint::findOrFail($id);

        if ($complaint->status != 'new') {
             return redirect('/complaint')->with('error', 'Gagal mengubah aduan, status aduan anda saat ini adalah $complaint->status_label');
        }

        $complaint->resident_id = $resident->id;
        $complaint->title = $request->input('title');
        $complaint->content = $request->input('content');

        if ($request->hasFile('photo_proof')) 
        {
            if (isset($complaint->photo_proof)) {
                Storage::delete($complaint->photo_proof);
            }
            $filePath = $request->file('photo_proof')->store('public/uploads');
            $complaint->photo_proof = $filePath;
        }

        $complaint->save();

        return redirect('/complaint')->with('success', 'Berhasil Mengubah Aduan.');
    }   

    public function destroy($id) 
    {
         $resident = Auth::user()->resident;
        if (!$resident) {
            return redirect('/complaint')->with('error', 'Akun anda belum terhubung data penduduk manapun.');
        }

        $complaint = Complaint::findOrFail($id);
        if ($complaint->status != 'new') {
             return redirect('/complaint')->with('error', 'Gagal menghapus aduan, status aduan anda saat ini adalah $complaint->status_label');
        }
        $complaint->delete();

        return redirect('/complaint')->with('success', 'Berhasil Menghapus Aduan.');
    }

    public function update_status(Request $request, $id) 
{       
    $request->validate([
        'status' => ['required', Rule::in(['new', 'processing', 'completed'])],
    ]);

    $complaint = Complaint::findOrFail($id);
    $oldStatus = $complaint->status_label;

    $complaint->status = $request->input('status');
    $complaint->save();

    // Tambah ini biar atribut ter-refresh dari database
    $complaint->refresh();

    // Sekarang status_label pasti berubah jadi 'Selesai' atau 'Sedang Diproses'
    $newStatus = $complaint->status_label;

    $complaint->resident->user->notify(
        new \App\Notifications\ComplaintStatusChanged($complaint, $oldStatus, $newStatus)
    );

    return redirect('/complaint')->with('success', 'Berhasil Mengubah Status.');
}

}

