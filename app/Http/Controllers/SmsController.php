<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Camp;
use App\Models\SmsLog;
use App\Jobs\SendSmsJob;

class SmsController extends Controller
{
    public function index()
    {
        $projects = Project::all();
        $camps = Camp::all();
        return view('sms.send_sms', compact('projects','camps'));
    }

    public function count(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'camp_id' => 'nullable|exists:camps,id',
        ]);

        $project = Project::find($request->project_id);

        $beneficiariesQuery = $project->beneficiaries();

        if($request->camp_id) {
            $beneficiariesQuery->where('camp_id', $request->camp_id);
        }

        $beneficiaries = $beneficiariesQuery->get();
        return response()->json([
            'count' => $beneficiaries->count(),
            'beneficiaries' => $beneficiaries
        ]);
    }

    public function send(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'camp_id' => 'nullable|exists:camps,id',
        ]);

        $project = Project::find($request->project_id);
        $beneficiariesQuery = $project->beneficiaries();

        if($request->camp_id) {
            $beneficiariesQuery->where('camp_id', $request->camp_id);
        }

        $beneficiaries = $beneficiariesQuery->get();

        foreach($beneficiaries as $beneficiary) {
            SendSmsJob::dispatch($beneficiary, $project->PROJECT_NAME);
        }

        return response()->json([
            'message' => 'تم إرسال الرسائل إلى قائمة المستفيدين بنجاح! الرسائل تعمل في الخلفية.'
        ]);
    }

    public function logs()
    {
        $smsLogs = SmsLog::with('beneficiary')->orderBy('created_at','desc')->get();
        return view('sms_logs', compact('smsLogs'));
    }
}
