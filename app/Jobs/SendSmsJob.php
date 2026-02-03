<?php

namespace App\Jobs;

use App\Services\SmsService;
use App\Models\SmsLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $beneficiary;
    protected $projectName;

    public function __construct($beneficiary, $projectName)
    {
        $this->beneficiary = $beneficiary;
        $this->projectName = $projectName;
    }

    public function handle()
    {
        $smsService = new SmsService();

        $message = "مرحباً {$this->beneficiary->HEAD_OF_FAMILY_NAME}، يوجد مشروع جديد: {$this->projectName} يمكنك الاستفادة منه الآن!";
        // إرسال SMS (حقيقي أو FAKE حسب إعدادات SmsService)
        // $this->beneficiary->PHONE_NUMBER
        $smsService->send('+970 592 867 862', $message);

        // تسجيل الرسالة في قاعدة البيانات
        SmsLog::create([
            'beneficiary_id' => $this->beneficiary->id,
            'PHONE_NUMBER' => $this->beneficiary->PHONE_NUMBER,
            'PROJECT_NAME' => $this->projectName,
            'MESSAGE' => $message
        ]);
    }
}
