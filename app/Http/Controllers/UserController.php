<?php

namespace App\Http\Controllers;

use App\Exports\UserExport;
use App\Models\User;
use App\Models\Scholarship;
use App\Models\Registrant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class UserController extends Controller
{
    public function store(Request $request)
    {
        // (Request $request) : class yang digunakan untuk mengambil value request, form get/post
        //validasi
        $request->validate([
            //'name_input' => 'validasi'
            //required : wajib di isi, min : minimal 3 character
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:8',
            //email:dns -> memastikan email valid, @gmail, dll
            'email' => 'required|email:dns',
            'password' => 'required|min:8',
        ], [
            //custom tulisan error
            'first_name.required' => 'Nama depan tidak boleh kosong',
            'first_name.min' => 'Nama depan harus diisi minimal 3 karakter',
            'last_name.required' => 'Nama belakang tidak boleh kosong',
            'last_name.min' => 'Nama belakang harus diisi minimal 3 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Email harus diisi dengan data yang valid',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password harus diisi minimal 8 karakter'
            //'name_input.validasi' => 'pesan'
        ]);
        //proses kirim data
        // create(): membuat data baru
        $createUser = User::create([
            // 'colum' => $request->name_input
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            //hash : enskripsi data agar yg tersimpan di db karakter acak,untuk menghindari kebocoran data pasword
            'password' => hash::make($request->password),
            'role' => 'user'
        ]);

        //menentukan perpindahan halaman
        if ($createUser) {
            return redirect()->route('login')->with('success', 'Berhasil membuat akun ! Silahkan login');
        } else {
            //back() : kembali ke halaman sebelumnnya
            return redirect()->back()->with('error', 'Gagal ! silahkan coba lagi ');
        }
    }

    public function loginSubmit(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ], [
            'email.required' => 'Email Harus diisi',
            'password.required' => 'Password Harus diisi'
        ]);
        //mengambil data yang akan di cek kecocokannya : email pw , username-pw
        $data = $request->only(['email', 'password']);
        //auth -> class authentication pd laravel yang menyimpan data sesion yang berhubungan dengan pengguna
        //attempt -> melakukan pengecekan data jika sesuai maka data pengguna di simpan pada session auth
        if (Auth::attempt($data)) {
            // pastikan session terupdate
            $user = Auth::user(); // ambil user terbaru dari DB
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil dilakukan!');
            } else {
                return redirect()->route('home')->with('success', 'Login berhasil dilakukan!');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal login, coba lagi');
        }

    }

    public function logout()
    {
        //menghapus sesi login
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Berhasil Logout! Silahkan login kembali Untuk akses lengkap');
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.user.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */


    /**
     * Display the specified resource.
     */
    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff'
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Staff berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    // Menampilkan halaman login
    public function showLogin()
    {
        return view('login', ['showNavbar' => false]);
    }

    // Menampilkan halaman signup
    public function showSignup()
    {
        return view('signup', ['showNavbar' => false]);
    }

    // Proses signup
    public function signupStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    // Logout
    // public function logout(Request $request)
    // {
    //     Auth::logout();
    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();
    //     return redirect()->route('login');
    // }

    // hapus petugas
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Data staff berhasil dihapus');
    }

    // public function exportExcel()
    // {
    //     $file_name ='user-file.xlsx';
    //     return Excel::download(new UserExport,$file_name);
    // }

    public function trash()
    {
        $userTrash = User::onlyTrashed()->get();
        return view('admin.user.trash', compact('userTrash'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->restore();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus seutuhnya!');
    }

    public function dataForDatatables()
    {
        $users = User::query();
        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('buttons', function ($data) {
                $btnEdit = '<a href="' . route('admin.users.edit', $data['id']) . '" class="btn btn-primary me-2">Edit</a>';
                $btnDelete = '<form class="me-2" action="' . route('admin.users.delete', $data['id']) . '" method="POST">' .
                    csrf_field() .
                    method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger">Hapus</button>
                    </form>';

                return '<div class="d-flex justify-content-center">' . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['buttons'])
            ->make(true); //mengubah query menjadi JSON (format yang dibaca datat
    }

    public function announcements()
    {
        // ambil pendaftaran user yang login
        $registrants = Registrant::with('scholarship')
            ->where('user_id', auth()->id())
            ->get();

        return view('user.announcements', compact('registrants'));
    }
    public function exportPdf()
    {
        $users = User::all();
        $pdf = Pdf::loadView('admin.user.pdf', compact('users'));

        return $pdf->download('users.pdf');
    }


    // public function exportPdf($ticketId)
    // {
    //     $ticket = Ticket::where('id', $ticketId)->with(['schedule.cinema', 'schedule.movie', 'promo', 'ticketPayment'])->first()->toArray();
    //     view()share('ticket',$ticket);

    //     $pdf = Pdf::loadView('schedule.export-pdf', $ticket);
    //     $fileName = 'TICKET' . $ticket['id'] . '.pdf';
    //     return $pdf->download($fileName);
    // }

}
