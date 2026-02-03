<?php

namespace App\Http\Controllers;

use App\Exports\BeneficiariesExport;
use App\Models\Beneficiary;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Camp;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Maatwebsite\Excel\Facades\Excel;

class FilterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::select('id', 'PROJECT_NAME')->get();
        $camps = Camp::select('id', 'CAMP_NAME')->get();
        return view('filter.index', compact('projects', 'camps'));
    }
    private function filteredBeneficiaries(Request $request)
    {
        $projectId = $request->project_id ?? null;
        $campId = $request->camp_id ?? null;

        $query = Beneficiary::with(['projects', 'camp']);

        // مستفيدين لم يستفيدوا من أي مشروع
        if (!$projectId) {
            $query->doesntHave('projects');
        }

        // مستفيدين حسب مشروع
        if ($projectId) {
            $query->whereHas('projects', function ($q) use ($projectId) {
                $q->where('projects.id', $projectId);
            });
        }

        // حسب المخيم
        if ($campId) {
            $query->where('camp_id', $campId);
        }

        return $query->orderBy('HEAD_OF_FAMILY_NAME', 'ASC')->get();
    }
    public function searchBeneficiaries(Request $request)
    {
        $beneficiaries = $this->filteredBeneficiaries($request);

        $data = $beneficiaries->map(function ($item) {
            return [
                'beneficiary_id' => $item->id,
                'HEAD_OF_FAMILY_NAME' => $item->HEAD_OF_FAMILY_NAME,
                'ID_NUM' => $item->ID_NUM,
                'PHONE_NUMBER' => $item->PHONE_NUMBER,
                'PROJECT_NAME' => $item->projects->first()->PROJECT_NAME ?? 'لم يستفد',
                'CAMP_NAME' => $item->camp->CAMP_NAME ?? '',
            ];
        });

        return response()->json([
            'recordsTotal' => $beneficiaries->count(),
            'recordsFiltered' => $beneficiaries->count(),
            'data' => $data
        ]);
    }
    public function exportBeneficiaries(Request $request)
{
    $beneficiaries = $this->filteredBeneficiaries($request);

    return Excel::download(
        new BeneficiariesExport($beneficiaries),
        'beneficiaries.xlsx'
    );
}
    public function checkFile()
    {
        return view('filter.filterfile');
    }
    public function checkBenficiaryExcel(Request $request)
{
   $request->validate([
        'file' => 'required|file|mimes:xlsx,xls'
    ]);

    $rows = Excel::toArray([], $request->file('file'))[0];

    // حذف الهيدر
    array_shift($rows); // أفضل من unset

    $results = [];

    foreach ($rows as $row) {
        $idNumber = trim($row[0]); // رقم الهوية
        if (! $idNumber) continue;

        $beneficiary = Beneficiary::where('ID_NUM', $idNumber)->first();

        if (! $beneficiary) {
            $results[] = [
                'id_number' => $idNumber,
                'name'      => '-',
                'status'    => 'غير موجود بالنظام',
                'project'   => '-'
            ];
            continue;
        }

        // جلب المشروع الذي استفاد منه هذا المستفيد
        $project = DB::table('project_beneficiaries')
            ->join('projects', 'project_beneficiaries.project_id', '=', 'projects.id')
            ->where('project_beneficiaries.beneficiary_id', $beneficiary->id)
            ->select('projects.PROJECT_NAME')
            ->first();

        $results[] = [
            'id_number' => $idNumber,
            'name'      => $beneficiary->HEAD_OF_FAMILY_NAME,
            'status'    => $project ? 'سبق أن استفاد من مشروع' : 'لم يستفد من أي مشروع',
            'project'   => $project ? $project->PROJECT_NAME : '-'
        ];
    }

    return view('filter.excel_result', compact('results'));
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
