<?php

namespace App\Http\Controllers;

use App\Services\MedicineService;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    protected $medicineService;

    public function __construct()
    {
        $this->medicineService = new MedicineService();
    }

    public function substance(Request $request)
    {
        $alphabets = $this->medicineService->getAlphabets();
        $substances = $this->medicineService->getSubstance($request);

        return view('pages.substance', [
            'alphabets'     => $alphabets,
            'substances'    => $substances
        ]);
    }

    public function medicine(Request $request)
    {
        $alphabets = $this->medicineService->getAlphabets("character");
        $medicines = $this->medicineService->getMedicines($request);

        return view('pages.medicine', [
            'alphabets'     => $alphabets,
            'medicines'    => $medicines
        ]);
    }

    public function substanceDetail(Request $request, $slug = '')
    {
        $substance = $this->medicineService->getSubstanceBySlug($slug);

        return view('pages.substance-detail', [
            'substance'    => $substance
        ]);
    }

    public function medicineDetail(Request $request, $slug = '')
    {
        $medicine = $this->medicineService->getMedicineBySlug($slug);

        return view('pages.medicine-detail', [
            'medicine'    => $medicine
        ]);
    }
}
