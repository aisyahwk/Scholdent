<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ScholarshipExport;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;


class ScholarshipController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $scholarships = Scholarship::all(); // ambil semua data
        return view('admin.scholarship.index', compact('scholarships'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.scholarship.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'category' => 'required|string',
            'timeline' => 'required|string',
            'description' => 'required|string',
        ]);

        Scholarship::create([
            'name' => $request->name,
            'category' => $request->category,
            'timeline' => $request->timeline,
            'description' => $request->description,
            'actived' => 1
        ]);
        return redirect()->route('admin.scholarships.index')->with('success', 'Beasiswa berhasil dibuat!');
    }


    /**
     * Display the specified resource.
     */
    public function show(Scholarship $scholarship)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Scholarship $scholarship, $id)
    {
        $scholarship = Scholarship::find($id);
        return view('admin.scholarship.edit', compact('scholarship'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'category' => 'required|string',
            'timeline' => 'required|string',
            'description' => 'required|string',
        ], [
            'name.required' => 'Nama Beasiswa harus diisi!',
            'category.required' => 'Kategori beasiswa harus diisi!',
            'timeline.required' => 'Timeline Beasiswa harus diisi!',
            'description.required' => 'Timeline Beasiswa harus diisi!'
        ]);

        $updateData = Scholarship::where('id', $id)->update([
            'name' => $request->name,
            'category' => $request->category,
            'timeline' => $request->timeline,
            'description' => $request->description
        ]);

        //perpindahan halaman
        if ($updateData) {
            return redirect()->route('admin.scholarships.index')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan coba lagi');
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $deleteData = Scholarship::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.scholarships.index')->with('success', 'Berhasil menghapus data!');
        } else {
            return redirect()->back()->with('failed', 'Gagal menghapus data, silahkan coba lagi');
        }
    }

    public function trash()
    {
        $scholarshipTrash = Scholarship::onlyTrashed()->get();
        return view('admin.scholarship.trash', compact('scholarshipTrash'));
    }

    public function restore($id)
    {
        $scholarships = Scholarship::onlyTrashed()->findOrFail($id);
        $scholarships->restore();
        return redirect()->route('admin.scholarships.index')->with('success', 'Beasiswa berhasil dikembalikan!');
    }

    public function deletePermanent($id)
    {
        $scholarship = Scholarship::onlyTrashed()->findOrFail($id);
        $scholarship->forceDelete();
        return redirect()->back()->with('success', 'Beasiswa berhasil dihapus permanen!');
    }

    public function exportExcel()
    {
        $file_name = 'Scholarship-file.xlsx';
        return Excel::download(new ScholarshipExport, $file_name);
    }

    public function nonAktif($id)
    {
        $scholarship = Scholarship::findOrFail($id);
        $scholarship->actived = 0;
        $scholarship->save();

        return redirect()->route('admin.scholarships.index')->with('success', "Beasiswa berhasil di nonaktifkan");
    }


    public function dataForDatatables()
    {
        $scholarships = Scholarship::query();

        return DataTables::of($scholarships)
            ->addIndexColumn()
            ->addColumn('activedBadge', function ($data) {
                //membuat data activedBadge yang akan mengembalikan badge warna sesuai status
                if ($data->actived == 1) {
                    return '<span class="badge badge-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-secondary">Non-Aktif</span>';
                }
            })
            ->addColumn('buttons', function ($data) {
                $btnEdit = '
        <a href="' . route('admin.scholarships.edit', $data->id) . '"
           class="btn btn-sm btn-primary me-1">
           Edit
        </a>';

                $btnDelete = '
        <form action="' . route('admin.scholarships.delete', $data->id) . '"
              method="POST"
              class="d-inline">
            ' . csrf_field() . method_field('DELETE') . '
            <button type="submit" class="btn btn-sm btn-danger me-1">
                Hapus
            </button>
        </form>';

                $btnNonAktif = '';
                if ($data->actived == 1) {
                    $btnNonAktif = '
            <form action="' . route('admin.scholarships.nonaktif', $data->id) . '"
                  method="POST"
                  class="d-inline">
                ' . csrf_field() . method_field('PUT') . '
                <button type="submit" class="btn btn-sm btn-warning">
                    Non-Aktif
                </button>
            </form>';
                }

                return '<div class="d-flex justify-content-center align-items-center">'
                    . $btnEdit . $btnDelete . $btnNonAktif .
                    '</div>';
            })
            ->rawColumns(['activedBadge', 'buttons'])
            ->make(true);
    }


    public function exportPdf()
    {
        $scholarships = Scholarship::all();
        $pdf = Pdf::loadView('admin.scholarship.pdf', compact('scholarships'));
        return $pdf->download('daftar_beasiswa.pdf');
    }
}
