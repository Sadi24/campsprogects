<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Beneficiary;
use App\Models\Camp;
use DataTables;
use Yajra\DataTables\DataTables as YajraDataTables;

class ProjectController extends Controller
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
        $projects = Project::orderBy('STARTIND_DATE', 'desc')->paginate(10);
        $camps = Camp::select('id', 'CAMP_NAME')->get();
        return view("projects.index", compact('projects', 'camps'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $camps = Camp::select('id', 'CAMP_NAME')->get();
        return view("projects.create", compact('camps'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'PROJECT_NAME' => 'required|string|max:255',
            'PROJECT_STATUS' => 'required|string|max:255',
            'STARTIND_DATE' => 'required|date',
            'ENDING_DATE' => 'required|date',


        ]);
        // إنشاء مشروع
        $project = Project::create([
            'PROJECT_NAME' => $request->PROJECT_NAME,
            'PROJECT_STATUS' => $request->PROJECT_STATUS,
            'STARTIND_DATE' => $request->STARTIND_DATE,
            'ENDING_DATE' => $request->ENDING_DATE,
            'PROJECT_DESC' => $request->PROJECT_DESC,
            'TOTAL_QUANTITY' => $request->TOTAL_QUANTITY,
            'CREATED_BY' => auth()->user()->id,
            'IS_HIDDEN' => "0",
        ]);
        // $project->camps()->attach($request->camp_ids);
        return redirect()->route('projects.index')->with('success', 'تم إضافة المشروع بنجاح!');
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
        $project = Project::find($id);
        return response()->json($project);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  Project $project)
    {
        $this->authorize('update', $project);
        $request->validate([
            'PROJECT_NAME' => 'required|string|max:255',
            'PROJECT_STATUS' => 'required|string|max:255',
            'STARTIND_DATE' => 'required|date',
            'ENDING_DATE' => 'required|date'
        ]);
        $project->update([
            'PROJECT_NAME' => $request->PROJECT_NAME,
            'PROJECT_STATUS' => $request->PROJECT_STATUS,
            'STARTIND_DATE' => $request->STARTIND_DATE,
            'ENDING_DATE' => $request->ENDING_DATE,
            'PROJECT_DESC' => $request->PROJECT_DESC,
            'TOTAL_QUANTITY' => $request->TOTAL_QUANTITY,
            'UPDATED_BY' => auth()->user()->id,
            'IS_HIDDEN' => "0",

        ]);
        $data = Project::orderBy('STARTIND_DATE', 'desc')->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'تم تعديل المشروع بنجاح',
            'data' => $data
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Project::find($id)->delete();
        $projects = Project::orderBy('STARTIND_DATE', 'desc')->paginate(10);
        return response()->json([
            'success' => true,
            'message' => 'تم تعديل المشروع بنجاح',
            'data' => $projects
        ]);
    }
    public function showAddBeneficiariesForm(Request $request, Project $project)
    {
        $query = Beneficiary::query();

        // فلترة حسب المخيم إذا تم اختيار مخيم
        if ($request->has('camp_id') && $request->camp_id != '') {
            $query->where('camp_id', $request->camp_id);
        }

        // استبعاد المستفيدين الذين سبق أن استفادوا من المشروع
        $query->whereNotIn('id', $project->beneficiaries()->pluck('beneficiary_id')->toArray());

        $beneficiaries = $query->get();

        // جلب جميع المخيمات لعرضها في البحث
        $camps = \App\Models\Camp::all();

        return view('projects.add-beneficiaries', compact('project', 'beneficiaries', 'camps'));
    }
    public function storeBeneficiaries(Request $request, Project $project)
    {
        $request->validate([
            'beneficiaries' => 'required|array',
        ]);

        $project->beneficiaries()->attach($request->beneficiaries);

        return back()->with('success', 'تمت الإضافة بنجاح');
    }
    public function assignCampAndBeneficiaries(Request $request)
    {
        $request->validate([
            'project_id'    => 'required|exists:projects,id',
            'camp_id'       => 'required|exists:camps,id',
            'auto_assign'   => 'nullable|boolean',
            'quantity'      => 'nullable|integer|min:1',
            'beneficiaries'=> 'nullable|array',
            'beneficiaries.*'=> 'exists:beneficiaries,id',
        ]);

        $project = Project::findOrFail($request->project_id);

        // ==============================
        // الوضع التلقائي
        // ==============================
        if ($request->auto_assign) {

            // جلب جميع المستفيدين في المخيم
            $beneficiaries = Beneficiary::where('camp_id', $request->camp_id)
                ->pluck('id');

            if ($beneficiaries->isEmpty()) {
                return response()->json([
                    'message' => 'لا يوجد مستفيدين في هذا المخيم'
                ], 422);
            }

            $quantity = $beneficiaries->count();
        }
        // ==============================
        // الوضع اليدوي
        // ==============================
        else {

            if (!$request->quantity || empty($request->beneficiaries)) {
                return response()->json([
                    'message' => 'يجب إدخال الكمية واختيار المستفيدين'
                ], 422);
            }

            $quantity = $request->quantity;
            $beneficiaries = collect($request->beneficiaries);
        }

        // ==============================
        // التحقق من الكمية المتبقية في المشروع
        // ==============================
        $used = $project->camps()->sum('camp_project.quantity');
        $remaining = $project->TOTAL_QUANTITY - $used;

        if ($quantity > $remaining) {
            return response()->json([
                'message' => 'الكمية أكبر من الكمية المتبقية في المشروع'
            ], 422);
        }

        // ==============================
        // إضافة المخيم مع الكمية
        // ==============================
        $project->camps()->syncWithoutDetaching([
            $request->camp_id => ['quantity' => $quantity]
        ]);

        // ==============================
        // إضافة المستفيدين للمشروع
        // ==============================
        foreach ($beneficiaries as $beneficiaryId) {
            $project->beneficiaries()->syncWithoutDetaching([
                $beneficiaryId => ['camp_id' => $request->camp_id]
            ]);
        }

        return response()->json([
            'message' => 'تمت إضافة المخيم والمستفيدين بنجاح'
        ]);
    }
}
