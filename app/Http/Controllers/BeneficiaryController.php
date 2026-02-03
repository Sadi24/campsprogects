<?php

namespace App\Http\Controllers;

use App\Imports\BeneficiariesImport;
use Illuminate\Http\Request;
use App\Models\Camp;
use App\Models\Beneficiary;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Excel;

class BeneficiaryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $beneficiaries = Beneficiary::with('camp')->orderBy('HEAD_OF_FAMILY_NAME', 'ASC')->paginate(25);
        $camps = Camp::select('id', 'CAMP_NAME')->get();

        return view('beneficiaries.index', compact('beneficiaries', 'camps'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $camps = Camp::select('id', 'CAMP_NAME')->get();
        return view("Beneficiaries.create", compact('camps'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'HEAD_OF_FAMILY_NAME' => 'required|string|max:255',
            'ID_NUM' => 'required|string|max:255',
            'PHONE_NUMBER' => 'required|string|max:10',
            'NUMBER_OF_MEMBERS' => 'required|string|max:255',
            'camp_id' => 'required|integer|exists:camps,id'

        ]);
        // إنشاء المستفيد
        $camp = Beneficiary::create([
            'HEAD_OF_FAMILY_NAME' => $request->HEAD_OF_FAMILY_NAME,
            'ID_NUM' => $request->ID_NUM,
            'DATE_OF_BIRTH' => $request->DATE_OF_BIRTH,
            'PHONE_NUMBER' => $request->PHONE_NUMBER,
            'NUMBER_OF_MEMBERS' => $request->NUMBER_OF_MEMBERS,
            'EMAIL' => $request->EMAIL,
            'ADDRESS' => $request->ADDRESS,
            'MARITAL_STATUS' => $request->MARITAL_STATUS,
            'WIFE_NAME' => $request->WIFE_NAME,
            'WIFE_ID_NUM' => $request->WIFE_ID_NUM,
            'BENFICIARY_STATUS' => $request->BENFICIARY_STATUS,
            'NOTES' => $request->NOTES,
            'CREATED_BY' => auth()->user()->id,
            'IS_HIDDEN' => "0",
            'camp_id' => $request->camp_id,
        ]);
        if ($request->hasFile('beneficiaries_file')) {
            Excel::import(
                new BeneficiariesImport($camp->id),
                $request->file('beneficiaries_file')
            );
        }

        return redirect()->route('beneficiaries.index')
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
        $beneficiary = Beneficiary::find($id);
        return response()->json($beneficiary);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'HEAD_OF_FAMILY_NAME' => 'required|string|max:255',
            'ID_NUM' => 'required|string|max:255',
            'PHONE_NUMBER' => 'required|string|max:10',
            'NUMBER_OF_MEMBERS' => 'required|integer',
            'camp_id' => 'required|integer|exists:camps,id',
            'DATE_OF_BIRTH' => 'nullable|date',
            'EMAIL' => 'nullable|email',
            'ADDRESS' => 'nullable|string|max:255',
            'MARITAL_STATUS' => 'nullable|integer',
            'WIFE_NAME' => 'nullable|string|max:255',
            'WIFE_ID_NUM' => 'nullable|string|max:20',
            'BENFICIARY_STATUS' => 'nullable|integer',
            'NOTES' => 'nullable|string',
        ]);

        $beneficiary = Beneficiary::findOrFail($id);

        $beneficiary->update([
            'HEAD_OF_FAMILY_NAME' => $request->HEAD_OF_FAMILY_NAME,
            'ID_NUM' => $request->ID_NUM,
            'DATE_OF_BIRTH' => $request->DATE_OF_BIRTH,
            'PHONE_NUMBER' => $request->PHONE_NUMBER,
            'NUMBER_OF_MEMBERS' => $request->NUMBER_OF_MEMBERS,
            'EMAIL' => $request->EMAIL,
            'ADDRESS' => $request->ADDRESS,
            'MARITAL_STATUS' => $request->MARITAL_STATUS,
            'WIFE_NAME' => $request->WIFE_NAME,
            'WIFE_ID_NUM' => $request->WIFE_ID_NUM,
            'BENFICIARY_STATUS' => $request->BENFICIARY_STATUS,
            'NOTES' => $request->NOTES,
            'GENDER'=>$request->GENDER,
            'UPDATED_BY' => auth()->user()->id,
            'IS_HIDDEN' => 0,
            'camp_id' => $request->camp_id,
        ]);

        $data = Beneficiary::with('camp')
            ->orderBy('HEAD_OF_FAMILY_NAME', 'asc')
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
        $beneficiary = Beneficiary::findOrFail($id);
        // التأكد من عدم وجود مشاريع مرتبطة
        if ($beneficiary->projects()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف المستفيد لأنه مرتبط بمشاريع'
            ], 400);
        }
        $beneficiary->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المستفيد بنجاح'
        ]);
    }
    public function checkId(Request $request)
    {
        $id = trim($request->id_number);
        $isWife = $request->boolean('WIFE', false); // القيمة الافتراضية false

        // تحقق من الطول
        if (!preg_match('/^\d{9}$/', $id)) {
            return response()->json(['valid' => false, 'message' => 'رقم الهوية يجب أن يتكون من 9 أرقام']);
        }

        // تحقق من الرقم الأول
        if (!in_array($id[0], ['4', '8', '9'])) {
            return response()->json(['valid' => false, 'message' => 'رقم الهوية غير فلسطيني']);
        }

        // خوارزمية MOD10
        $sum = 0;
        for ($i = 0; $i < 9; $i++) {
            $digit  = (int) $id[$i];
            $weight = ($i % 2 === 0) ? 1 : 2;
            $temp = $digit * $weight;
            if ($temp > 9) {
                $temp = intdiv($temp, 10) + ($temp % 10);
            }
            $sum += $temp;
        }

        if ($sum % 10 !== 0) {
            return response()->json(['valid' => false, 'message' => 'رقم الهوية غير صحيح']);
        }
        // التحقق من وجود الرقم مسبقًا حسب نوع الهوية
        if ($isWife) {
            $exists = DB::table('beneficiaries')->where('WIFE_ID_NUM', $id)->exists();
            if ($exists) {
                return response()->json(['valid' => false, 'message' => 'رقم هوية الزوجة موجود مسبقًا في النظام']);
            }
        } else {
            $exists = DB::table('beneficiaries')->where('ID_NUM', $id)->exists();

            if ($exists) {
                return response()->json(['valid' => false, 'message' => 'رقم الهوية موجود مسبقًا في النظام']);
            }
        }

        // الرقم صحيح وغير موجود
        return response()->json(['valid' => true, 'message' => 'رقم الهوية صحيح وغير موجود']);
    }
}
