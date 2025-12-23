<?php

namespace App\Http\Controllers;

use App\Models\BodyPart;
use App\Models\CommonDisease;
use App\Models\DiseaseGroup;
use App\Services\SickService;
use Illuminate\Http\Request;

class SickController extends Controller
{
    protected $sickService;

    public function __construct()
    {
        $this->sickService = new SickService();
    }

    public function index(Request $request)
    {
        $bodyPart = BodyPart::select('id', 'name', 'slug')
            ->orderbyDesc('created_at')
            ->where(['status' => 2])
            ->get();

        $commonDisease = CommonDisease::select('id', 'image', 'name', 'slug')
            ->orderbyDesc('created_at')
            ->where(['status' => 2])
            ->get();

        $diseaseGroup = DiseaseGroup::select('id', 'image', 'name', 'slug')
            ->orderbyDesc('created_at')
            ->where(['status' => 2])
            ->get();

        $sickSeasonal = $this->sickService->getSickBySeasonal();

        return view('pages.sick', [
            'head' => ['title' => "1001 bệnh thường gặp", 'description' => "Thông tin 1001 bệnh thường gặp, tra cứu chính xác tình trạng, nguyên nhân, cách phòng và điều trị bệnh nhờ thông tin y khoa đầy đủ. Phân loại các bệnh theo mùa, giới tính, nhóm bệnh, đưa ra phương pháp phòng bênh thích hợp."],
            'bodyPart' => $bodyPart,
            'commonDisease' => $commonDisease,
            'sickSeasonal' => $sickSeasonal,
            'diseaseGroup'  => $diseaseGroup
        ]);
    }

    public function sickDetail(Request $request, $id, $slug = '')
    {
        $sicks = $this->sickService->get();
        $sick = $this->sickService->getSickBySlug($slug);

        return view('pages.sick-detail', [
            'sicks'    => $sicks,
            'sick_detail'     => $sick
        ]);
    }
}
