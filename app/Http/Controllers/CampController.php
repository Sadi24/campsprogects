<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Camp;
use App\Imports\BeneficiariesImport;
use App\Models\Beneficiary;
use Maatwebsite\Excel\Facades\Excel;

class CampController extends Controller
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
        $camps = Camp::orderBy('created_at', 'desc')->paginate(10);
        return view('camps.index', compact('camps'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Camps.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'CAMP_NAME' => 'required|string|max:255',
            'CAMP_REPRESENTATOR' => 'required|string|max:255',
            'CAMP_REPRESENTATOR_PHONE' => 'required|string|max:10',
            'CAMP_ADRESS' => 'required|string|max:255',
            'beneficiaries_file' => 'nullable|mimes:xlsx,xls'

        ]);

        // إنشاء المخيم
        $camp = Camp::create([
            'CAMP_NAME' => $request->CAMP_NAME,
            'CAMP_REPRESENTATOR' => $request->CAMP_REPRESENTATOR,
            'CAMP_LOCATION' => $request->CAMP_LOCATION,
            'CAMP_REPRESENTATOR_PHONE' => $request->CAMP_REPRESENTATOR_PHONE,
            'CAMP_ADRESS' => $request->CAMP_ADRESS,
            'SECOND_CAMP_REPRESENTATOR_PHONE' => $request->SECOND_CAMP_REPRESENTATOR_PHONE,
            'NOTES' => $request->NOTES,
            'CREATED_BY' => auth()->user()->id,
            'IS_HIDDEN' => "0",
        ]);

        // إذا وُجد ملف مستفيدين
        if ($request->hasFile('beneficiaries_file')) {
            Excel::import(
                new BeneficiariesImport($camp->id),
                $request->file('beneficiaries_file')
            );
        }
        return redirect()->route('camps.index')
            ->with('success', 'تم الإنشاء بنجاح!');;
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
        $camp = Camp::findOrFail($id);
        return response()->json($camp);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Camp::findOrFail($id)->update($request->all());

        $data = Camp::orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'تم تعديل المستفيد بنجاح',
            'data' => $data
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $camp = Camp::findOrFail($id);
        // التأكد من عدم وجود مشاريع مرتبطة
        if ($camp->projects()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف المخيم لأنه مرتبط بمشاريع'
            ], 400);
        }
        $camp->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المخيم بنجاح'
        ]);
    }
    public function getBeneficiaries(Request $request)
    {
        $request->validate([
            'camp_id' => 'required|exists:camps,id'
        ]);

        $beneficiaries = Camp::findOrFail($request->camp_id)
            ->beneficiaries()
            ->whereDoesntHave('projects', function ($q) use ($request) {
                $q->where('projects.id', $request->project_id);
            })
            ->select('beneficiaries.id', 'beneficiaries.HEAD_OF_FAMILY_NAME')
            ->orderBy('HEAD_OF_FAMILY_NAME', 'asc')
            ->get();


        return response()->json(
            $beneficiaries->map(function ($b) {
                return [
                    'id'   => $b->id,
                    'name' => $b->HEAD_OF_FAMILY_NAME
                ];
            })
        );
    }
}
