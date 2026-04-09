<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Siswa;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AspirasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Aspirasi::with(['siswa', 'kategori']);

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->input('tanggal'));
        }

        if ($request->filled('bulan')) {
            $bulan = $request->input('bulan');
            [$year, $month] = explode('-', $bulan);
            $query->whereYear('created_at', $year)
                  ->whereMonth('created_at', $month);
        }

        if ($request->filled('nis')) {
            $query->where('nis', $request->input('nis'));
        }

        if ($request->filled('id_kategori')) {
            $query->where('id_kategori', $request->input('id_kategori'));
        }

        $aspirasis = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        $siswas = Siswa::orderBy('nama_siswa')->get();
        $kategoris = Kategori::orderBy('ket_kategori')->get();

        // Ensure storage link exists
        $this->ensureStorageLink();

        return view('aspirasi.index', compact('aspirasis', 'siswas', 'kategoris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $siswas = Siswa::all();
        $kategoris = Kategori::all();

        $actionRoute = $request->routeIs('user.*') ? route('user.aspirasi.store') : route('aspirasi.store');
        $backRoute = $request->routeIs('user.*') ? route('user.dashboard') : route('aspirasi.index');
        $hideIdPelaporan = $request->routeIs('user.*');
        $userSiswa = null;

        if ($request->routeIs('user.*')) {
            $userSiswa = Siswa::where('email', $request->user()->email)->first();
        }

        return view('aspirasi.create', compact('siswas', 'kategoris', 'actionRoute', 'backRoute', 'hideIdPelaporan', 'userSiswa'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'nis' => 'required|integer',
            'id_kategori' => 'required|integer',
            'lokasi' => 'required|string|max:50',
            'ket' => 'required|string|max:50',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        if (! $request->routeIs('user.*')) {
            $rules['id_pelaporan'] = 'required|integer|unique:aspirasis';
        }

        $validated = $request->validate($rules);

        if ($request->routeIs('user.*')) {
            $userSiswa = Siswa::where('email', $request->user()->email)->first();
            if (! $userSiswa) {
                return back()->withErrors(['nis' => 'Akun user ini tidak terkait dengan data siswa.'])->withInput();
            }

            $validated['nis'] = $userSiswa->nis;
            $validated['id_pelaporan'] = (Aspirasi::max('id_pelaporan') ?? 0) + 1;
        }

        // Handle file upload
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-_.]/', '_', $file->getClientOriginalName());
            Storage::disk('public')->putFileAs('aspirasi', $file, $filename);
            $validated['foto'] = 'aspirasi/' . $filename;
        }

    

        if ($request->routeIs('user.*')) {
            return redirect()->route('user.dashboard')->with('success', 'Aspirasi berhasil ditambahkan');
        }

        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Aspirasi $aspirasi)
    {
        $aspirasi->load(['siswa', 'kategori']);
        return view('aspirasi.show', compact('aspirasi'));
    }

    /**
     * Display user aspirasi history.
     */
    public function userIndex(Request $request)
    {
        $userSiswa = Siswa::where('email', $request->user()->email)->first();

        if (! $userSiswa) {
            return redirect()->route('user.dashboard')->with('error', 'Data siswa tidak ditemukan untuk akun ini.');
        }

        $aspirasis = Aspirasi::with(['kategori'])
            ->where('nis', $userSiswa->nis)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.aspirasi.index', compact('aspirasis', 'userSiswa'));
    }

    /**
     * Display the specified user aspirasi.
     */
    public function userShow(Request $request, Aspirasi $aspirasi)
    {
        $userSiswa = Siswa::where('email', $request->user()->email)->first();

        if (! $userSiswa || $aspirasi->nis !== $userSiswa->nis) {
            abort(403);
        }

        $aspirasi->load(['kategori']);
        return view('user.aspirasi.show', compact('aspirasi', 'userSiswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Aspirasi $aspirasi)
    {
        $siswas = Siswa::all();
        $kategoris = Kategori::all();
        $statuses = Aspirasi::getStatuses();
        return view('aspirasi.edit', compact('aspirasi', 'siswas', 'kategoris', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Aspirasi $aspirasi)
    {
        $validated = $request->validate([
            'id_pelaporan' => 'required|integer|unique:aspirasis,id_pelaporan,' . $aspirasi->id_aspirasi . ',id_aspirasi',
            'nis' => 'required|integer',
            'id_kategori' => 'required|integer',
            'lokasi' => 'required|string|max:50',
            'ket' => 'required|string|max:50',
            'status' => 'required|in:Menunggu,Proses,Selesai',
            'feedback' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-_.]/', '_', $file->getClientOriginalName());
            Storage::disk('public')->putFileAs('aspirasi', $file, $filename);
            $validated['foto'] = 'aspirasi/' . $filename;
        }

        $aspirasi->update($validated);

        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Aspirasi $aspirasi)
    {
        $aspirasi->delete();
        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil dihapus');
    }

    /**
     * Update status aspirasi
     */
    public function updateStatus(Request $request, Aspirasi $aspirasi)
    {
        $validated = $request->validate([
            'status' => 'required|in:Menunggu,Proses,Selesai',
        ]);

        $aspirasi->update($validated);

        return redirect()->back()->with('success', 'Status aspirasi berhasil diperbarui');
    }

    /**
     * Display timeline aspirasi by month
     */
    public function timeline()
    {
        $aspirasis = Aspirasi::with(['siswa', 'kategori'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Group by bulan
        $timelineData = $aspirasis->groupBy(function ($item) {
            return $item->created_at->format('Y-m');
        });

        return view('aspirasi.timeline', compact('timelineData'));
    }

    /**
     * Serve aspirasi foto directly from storage when symlink is unavailable
     */
    public function showFoto($path)
    {
        $cleanPath = str_replace(['..', '\\'], '', $path);
        $storagePath = storage_path('app/public/' . $cleanPath);

        if (!file_exists($storagePath)) {
            abort(404);
        }

        return response()->file($storagePath);
    }

    /**
     * Ensure storage link exists for file uploads
     */
    private function ensureStorageLink(): void
    {
        try {
            $link = public_path('storage');
            $target = storage_path('app/public');
            
            // Create symlink if it doesn't exist
            if (!file_exists($link) && file_exists($target)) {
                if (PHP_OS_FAMILY === 'Windows') {
                    // For Windows, try to create junction
                    exec("mklink /D \"$link\" \"$target\" 2>NUL", $output, $return);
                } else {
                    // For Unix/Linux
                    @symlink($target, $link);
                }
            }
            
            // Ensure aspirasi directory exists
            $aspirasiDir = storage_path('app/public/aspirasi');
            if (!file_exists($aspirasiDir)) {
                @mkdir($aspirasiDir, 0755, true);
            }
        } catch (\Exception $e) {
            // Silent fail - logging can be added here if needed
        }
    }
}
