<?php

namespace App\Http\Controllers\Atasan;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class InventarisController extends Controller
{

    public function index()
    {
        $barangs = Barang::paginate(10);
        return view('atasan.inventaris.index', compact('barangs'));
    }


    public function show(Barang $barang)
    {
        return view('atasan.inventaris.show', compact('barang'));
    }
}
