<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class InventarisController extends Controller
{

    public function index()
    {
        $barangs = Barang::orderByDesc('created_at')->paginate(10)->withQueryString();
        return view('admin.inventaris.index', compact('barangs'));
    }


    public function create()
    {
        return view('admin.inventaris.create');
    }


    public function store(Request $request)
    {

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'required|in:ATK,elektronik,konsumsi,kebersihan,lainnya',
            'jumlah' => 'required|integer|min:0',
            'status_kepemilikan' => 'required|in:pinjam,sewa,pribadi',
            'kondisi' => 'required|in:rusak,layak',
            'tanggal_beli' => 'required|date',
            'spesifikasi' => 'nullable|string',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'nominal' => 'required|numeric|min:0',
        ]);

        $data = $request->only([
            'nama_barang','kategori_barang','jumlah','status_kepemilikan','kondisi',
            'tanggal_beli','spesifikasi','keterangan','nominal'
        ]);

        if ($request->hasFile('foto')) {
            try {
                $uploadPath = public_path('uploads/inventaris');
                if (!is_dir($uploadPath)) mkdir($uploadPath, 0755, true);

                $foto = $request->file('foto');
                $nama_foto = time().'_'.uniqid().'.'.$foto->getClientOriginalExtension();
                $foto->move($uploadPath, $nama_foto);
                $data['foto'] = $nama_foto;
            } catch (\Exception $e) {
                return redirect()->back()->withInput()->withErrors(['foto' => 'Gagal mengupload foto: '.$e->getMessage()]);
            }
        }

        try {
            DB::beginTransaction();
            $transaksi = Transaksi::create([
                'jenis' => 'pengeluaran',
                'kategori' => 'Lainnya',
                'tanggal' => $request->tanggal_beli,
                'deskripsi' => $request->nama_barang,
                'nominal' => $request->input('nominal', 0),
            ]);
            $data['transaksi_id'] = $transaksi->id;
            Barang::create($data);
            DB::commit();
            return redirect()->route('admin.inventaris.index')
                ->with('success', 'Barang & transaksi berhasil ditambahkan.')
                ->with('flash_type', 'crud');
        } catch (\Exception $e) {
            DB::rollBack();
            if (isset($data['foto']) && file_exists(public_path('uploads/inventaris/'.$data['foto']))) {
                @unlink(public_path('uploads/inventaris/'.$data['foto']));
            }
            return redirect()->back()->withInput()->withErrors(['general' => 'Gagal menyimpan data: '.$e->getMessage()]);
        }
    }

    public function show(Barang $barang)
    {
        return view('admin.inventaris.show', compact('barang'));
    }


    public function edit(Barang $barang)
    {
        $kategoriList = ['ATK', 'elektronik', 'konsumsi', 'kebersihan', 'lainnya'];
        $statusKepemilikanList = ['pinjam', 'sewa', 'pribadi'];
        $kondisiList = ['rusak', 'layak'];

        return view('admin.inventaris.edit', compact('barang', 'kategoriList', 'statusKepemilikanList', 'kondisiList'));
    }


    public function update(Request $request, Barang $barang)
    {

        if ($request->boolean('delete_photo')) {
            if ($barang->foto && file_exists(public_path('uploads/inventaris/'.$barang->foto))) {
                @unlink(public_path('uploads/inventaris/'.$barang->foto));
            }
            $barang->update(['foto' => null]);
            return response()->json(['success' => true, 'message' => 'Foto berhasil dihapus.']);
        }

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'required|in:ATK,elektronik,konsumsi,kebersihan,lainnya',
            'jumlah' => 'required|integer|min:0',
            'status_kepemilikan' => 'required|in:pinjam,sewa,pribadi',
            'kondisi' => 'required|in:rusak,layak',
            'tanggal_beli' => 'required|date',
            'spesifikasi' => 'nullable|string',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->only([
            'nama_barang','kategori_barang','jumlah','status_kepemilikan','kondisi',
            'tanggal_beli','spesifikasi','keterangan'
        ]);

        if ($request->hasFile('foto')) {
            try {
                $uploadPath = public_path('uploads/inventaris');
                if (!is_dir($uploadPath)) mkdir($uploadPath, 0755, true);

                if ($barang->foto && file_exists(public_path('uploads/inventaris/'.$barang->foto))) {
                    @unlink(public_path('uploads/inventaris/'.$barang->foto));
                }

                $foto = $request->file('foto');
                $nama_foto = time().'_'.uniqid().'.'.$foto->getClientOriginalExtension();
                $foto->move($uploadPath, $nama_foto);
                $data['foto'] = $nama_foto;
            } catch (\Exception $e) {
                return redirect()->back()->withInput()->withErrors(['foto' => 'Gagal mengupload foto: '.$e->getMessage()]);
            }
        }

        try {
            $barang->update($data);
            return redirect()->route('admin.inventaris.show', $barang->id_barang)
                ->with('success', 'Data barang berhasil diperbarui.')
                ->with('flash_type', 'crud');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['general' => 'Gagal memperbarui data: '.$e->getMessage()]);
        }
    }


    public function destroy(Barang $barang)
    {
        try {
            if ($barang->foto && file_exists(public_path('uploads/inventaris/'.$barang->foto))) {
                @unlink(public_path('uploads/inventaris/'.$barang->foto));
            }
            $barang->delete();

            return redirect()->route('admin.inventaris.index')
                ->with('success', 'Barang berhasil dihapus.')
                ->with('flash_type', 'crud');
        } catch (\Exception $e) {
            return redirect()->route('admin.inventaris.index')->withErrors(['general' => 'Gagal menghapus barang: '.$e->getMessage()]);
        }
    }
}
