<?php

namespace App\Http\Controllers;

use App\Models\Registrant;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RegistrantsExport;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class RegistrantsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $registrants = Registrant::with(['user', 'scholarship'])->get();
        return view('admin.registrants.index', compact('registrants'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.registrants.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $registrants)
    {
        $registrants = Registrant::with(['user', 'scholarship'])->get();

        $request->validate([
            'user_id' => 'required|integer',
            'scholarship_id' => 'nullable|integer',
            'status' => 'required|string'
        ]);

        Registrant::create($request->all());

        return view('admin.registrants.index', compact('registrants'))
            ->with('success', 'Pendaftar berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    // Fungsi detail (opsional)
    public function show($id)
    {
        $registrant = Registrant::with(['user', 'scholarship'])->findOrFail($id);
        return view('admin.registrants.show', compact('registrant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $registrant = Registrant::with(['user', 'scholarship'])->findOrFail($id);
        return view('admin.registrants.edit', compact('registrant'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diterima,ditolak',
        ]);

        $registrant = Registrant::findOrFail($id);
        $registrant->update($request->all());

        return redirect()->route('admin.registrants.index')
            ->with('success', 'Data pendaftar berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $registrant = Registrant::findOrFail($id);
        $registrant->delete(); // soft delete
        return redirect()->route('admin.registrants.index')
            ->with('success', 'Data dipindahkan ke sampah!');
    }

    public function trash()
    {
        $registrantTrash = Registrant::onlyTrashed()->with(['user', 'scholarship'])->get();
        return view('admin.registrants.trash', compact('registrantTrash'));
    }

    public function restore($id)
    {
        $registrant = Registrant::onlyTrashed()->findOrFail($id);
        $registrant->restore();
        return redirect()->route('admin.registrants.index')
            ->with('success', 'Data berhasil dikembalikan!');
    }

    public function deletePermanent($id)
    {
        $registrant = Registrant::onlyTrashed()->findOrFail($id);
        $registrant->forceDelete();
        return redirect()->route('admin.registrants.trash')
            ->with('success', 'Data berhasil dihapus permanen!');
    }
    public function dataForDatatables()
    {
        $registrants = Registrant::with(['user', 'scholarship'])->select('registrants.*');

        return DataTables::of($registrants)
            ->addIndexColumn()
            ->addColumn('user_name', fn($r) => $r->user->name ?? '-')
            ->addColumn('user_email', fn($r) => $r->user->email ?? '-')
            ->addColumn('scholarship_name', fn($r) => $r->scholarship->name ?? '-')
            ->addColumn('status_badge', function ($r) {
                if ($r->status == 'menunggu') {
                    return '<span class="badge bg-warning">Menunggu</span>';
                } elseif ($r->status == 'diterima') {
                    return '<span class="badge bg-success">Diterima</span>';
                } elseif ($r->status == 'ditolak') {
                    return '<span class="badge bg-danger">Ditolak</span>';
                }
                return '<span class="badge bg-secondary">' . $r->status . '</span>';
            })
            ->addColumn('action', function ($r) {
                $btnDetail = '<a href="' . route('admin.registrants.show', $r->id) . '" class="btn btn-info btn-sm me-1">Detail</a>';

                $btnTerima = '';
                $btnTolak = '';
                if ($r->status == 'menunggu') {
                    $btnTerima = '<form action="' . route('admin.registrants.update', $r->id) . '" method="POST" style="display:inline-block;">'
                        . csrf_field() . method_field('PUT') . '
                    <input type="hidden" name="status" value="diterima">
                    <button type="submit" class="btn btn-success btn-sm me-1">Terima</button>
                </form>';

                    $btnTolak = '<form action="' . route('admin.registrants.update', $r->id) . '" method="POST" style="display:inline-block;">'
                        . csrf_field() . method_field('PUT') . '
                    <input type="hidden" name="status" value="ditolak">
                    <button type="submit" class="btn btn-danger btn-sm me-1">Tolak</button>
                </form>';
                }

                // tombol hapus (soft delete)
                $btnHapus = '<form action="' . route('admin.registrants.delete', $r->id) . '" method="POST" style="display:inline-block;">'
                    . csrf_field() . method_field('DELETE') . '
                <button type="submit" class="btn btn-warning btn-sm">Hapus</button>
            </form>';

                return $btnDetail . $btnTerima . $btnTolak . $btnHapus;
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    // public function register(Request $request, $id)
    // {
    //     $request->validate([
    //         'nik' => 'required|string|max:20',
    //         'birth_place' => 'required|string|max:50',
    //         'birth_date' => 'required|date',
    //         'school_origin' => 'required|string|max:100',
    //         'document_ijazah' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
    //         'document_kk' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
    //     ]);

    //     $data = $request->only([
    //         'nik',
    //         'birth_place',
    //         'birth_date',
    //         'school_origin'
    //     ]);

    //     $data['user_id'] = auth()->id();          // user yang daftar
    //     $data['scholarship_id'] = $id;            // ID beasiswa
    //     $data['status'] = 'menunggu';

    //     // Upload dokumen
    //     if ($request->hasFile('document_ijazah')) {
    //         $data['document_ijazah'] = $request->file('document_ijazah')->store('dokumen', 'public');
    //     }
    //     if ($request->hasFile('document_kk')) {
    //         $data['document_kk'] = $request->file('document_kk')->store('dokumen', 'public');
    //     }

    //     Registrant::create($data);

    //     return redirect()->route('user.categories.my-registrants')
    //         ->with('success', 'Pendaftaran berhasil, silakan tunggu konfirmasi admin.');
    // }




    public function exportExcel()
    {
        $file_name = 'registrants-file.xlsx';
        return Excel::download(new RegistrantsExport, $file_name);
    }

    public function announcements()
{
    $registrants = Registrant::where('user_id', auth()->id())->get();
    return view('user.announcements', compact('registrants'));
}

public function exportPdf()
    {
        $registrants = Registrant::with('scholarship')->get();
        $pdf = Pdf::loadView('admin.registrants.pdf', compact('registrants'));
        return $pdf->download('data_pendaftar.pdf');
    }
}
