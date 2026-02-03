@extends('layouts.app')
@section('content')
    <section class="w-100 card d-flex justify-content-center mx-3 ">
        <form style="padding: 30px;" action="{{ route('beneficiaries.store') }}" method="POST">
            @csrf
            <meta name="csrf-token" content="{{ csrf_token() }}">

            <div class="row">
                <div class="col-4">
                    <label for="HEAD_OF_FAMILY_NAME" class="form-label">اسم رب الاسرة </label>
                    <input type="text" id="HEAD_OF_FAMILY_NAME" name="HEAD_OF_FAMILY_NAME" class="form-control"
                        placeholder="اسم رب الاسرة">
                </div>
                <div class="col-4">
                    <label for="ID_NUMBER" class="form-label">رقم الهوية</label>
                    <input type="text" class="form-control" id="ID_NUM" name="ID_NUM" placeholder="رقم الهوية">
                    <small id="id_feedback" class="text-danger"></small>
                </div>

                <div class="col-4">
                    <label for="FULL_NAME" class="form-label label-custom-style">تاريخ الميلاد </label>
                    <input type="date" class="form-control" id="DATE_OF_BIRTH" name="DATE_OF_BIRTH">
                </div>
            </div>
            <div class="row">
                <div class="col-4">
                    <label for="PHONE_NUMBER" class="form-label label-custom-style">رقم الجوال</label>
                    <input type="text" class="form-control" id="PHONE_NUMBER" name="PHONE_NUMBER">
                </div>
                <div class="col-4">
                    <label for="NUMBER_OF_MEMBERS" class="form-label label-custom-style"> عدد الافراد
                    </label>
                    <input type="text" id="NUMBER_OF_MEMBERS" name="NUMBER_OF_MEMBERS" class="form-control"
                        placeholder="عدد الافراد">
                </div>
                <div class="col-4">
                    <label for="GENDER" class="form-label">الجنس</label>
                    <select class="form-control" id="GENDER" name="GENDER" aria-label="Default select example">
                        <option value="1">ذكر</option>
                        <option value="2">انثى</option>
                    </select>
                </div>


            </div>
            <div class="row">
                <div class="col-4">
                    <label for="MARITAL_STATUS" class="form-label">الحالة الاجتماعية </label>
                    <select class="form-control" id="MARITAL_STATUS" name="MARITAL_STATUS"
                        aria-label="Default select example">
                        <option value="1">متزوج</option>
                        <option value="2">ارمل</option>
                    </select>
                </div>
                <div class="col-4">
                    <label for="WIFE_NAME" class="form-label">اسم الزوجة </label>
                    <input type="text" class="form-control" id="WIFE_NAME" name="WIFE_NAME" placeholder="اسم الزوجة">
                </div>
                <div class="col-4">
                    <label for="WIFE_ID_NUM" class="form-label">رقم هوية الزوجة </label>
                    <input type="text" class="form-control" id="WIFE_ID_NUM" name="WIFE_ID_NUM"
                        placeholder="رقم هوية الزوجة">
                    <small id="WIFE_ID_NUM_FEED_BACK" class="text-danger"></small>
                </div>

            </div>
            <div class="row">
                <div class="col-4">
                    <label for="FULL_NAME" class="form-label">المخيم </label>
                    <select class="form-select" name="camp_id" id="camp_id" aria-label="Default select example">
                        @foreach ($camps as $camp)
                            <option value="{{ $camp->id }}">
                                {{ $camp->CAMP_NAME }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4">
                    <label for="ADDRESS" class="form-label">العنوان بالتفصيل</label>
                    <input type="text" class="form-control" id="ADDRESS" name="ADDRESS"
                        placeholder="name@example.com">
                </div>
                <div class="col-4">
                    <label for="BENFICIARY_STATUS" class="form-label label-custom-style"> حالة المستفيد </label>
                    <select class="form-select" id="BENFICIARY_STATUS" name="BENFICIARY_STATUS"
                        aria-label="Default select example">
                        <option value="1">نشظ</option>
                        <option value="2">غير نشط</option>
                    </select>
                </div>


            </div>
            <div class="row">
                <div class="col-4">
                    <label for="EMAIL" class="form-label label-custom-style">البريد الإلكتروني (اختياري)
                    </label>
                    <input type="text" id="EMAIL" name="EMAIL" class="form-control"
                        placeholder="البريد الالكتروني">
                </div>
                <div class="col-4">
                    <label for="NOTES" class="form-label label-custom-style">ملاحظات </label>
                    <textarea id="NOTES" name="NOTES" class="form-control" placeholder="أضف ملاحظات (اختياري)" rows="4"></textarea>

                </div>

            </div>
            <div class="d-flex justify-content-center">
                <button class="btn btn-success mt-3" id="addBtn">اضافة</button>

            </div>
        </form>


    </section>
    <script>
// مثال على رقم الزوجة
$('#WIFE_ID_NUM').on('blur keyup', function(){
    let input = $(this);
    $.ajax({
        url: "{{ route('check.id') }}",
        type: "POST",
        data: {
            id_number: input.val(),
            WIFE: true, // نرسل أن هذا رقم زوجة
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res){
            if(res.valid){
                input.removeClass('is-invalid').addClass('is-valid');
                input.siblings('small').text('');
            } else {
                input.removeClass('is-valid').addClass('is-invalid');
                input.siblings('small').text(res.message);
            }
        }
    });
});

// مثال على رقم الهوية
$('#ID_NUM').on('blur keyup', function(){
    let input = $(this);
    $.ajax({
        url: "{{ route('check.id') }}",
        type: "POST",
        data: {
            id_number: input.val(),
            WIFE: false,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res){
            if(res.valid){
                input.removeClass('is-invalid').addClass('is-valid');
                input.siblings('small').text('');
            } else {
                input.removeClass('is-valid').addClass('is-invalid');
                input.siblings('small').text(res.message);
            }
        }
    });
});
// $(document).ready(function(){

//     function validateField(field){
//         field.next('.error-msg').remove();
//         field.removeClass('is-invalid');

//         let id = field.attr('id');
//         let value = field.val().trim();
//         let isValid = true;

//         // الحقول النصية المطلوبة
//         if(['HEAD_OF_FAMILY_NAME''PHONE_NUMBER','NUMBER_OF_MEMBERS ,#EMAIL'].includes(id) && value === ''){
//             field.addClass('is-invalid')
//                 .after('<span class="error-msg">هذا الحقل مطلوب</span>');
//             isValid = false;
//         }


//         // رقم الهاتف
//         if(id === 'PHONE_NUMBER' && value !== '' && !/^\d{9,10}$/.test(value)){
//             field.addClass('is-invalid')
//                 .after('<span class="error-msg">رقم الهاتف غير صحيح</span>');
//             isValid = false;
//         }

//         // البريد الإلكتروني اختياري
//         if(id === 'EMAIL' && value !== '' && !/^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/.test(value)){
//             field.addClass('is-invalid')
//                 .after('<span class="error-msg">البريد الإلكتروني غير صحيح</span>');
//             isValid = false;
//         }

//         return isValid;
//     }

//     // Live validation عند الكتابة أو تغيير القيمة
//     $('#HEAD_OF_FAMILY_NAME, #PHONE_NUMBER, #NUMBER_OF_MEMBERS,  #EMAIL').on('input change', function(){
//         validateField($(this));
//     });



//     // عند الإرسال مع Scroll to First Error
//     $('form').submit(function(e){
//         e.preventDefault();
//         let isValid = true;
//         let firstErrorField = null;

//         // التحقق من الحقول النصية
//         $('#HEAD_OF_FAMILY_NAME, #PHONE_NUMBER, #NUMBER_OF_MEMBERS, #EMAIL').each(function(){
//             if(!validateField($(this))){
//                 isValid = false;
//             }
//         });





//         if(isValid){
//             this.submit();
//         }
//     });

// });


    </script>
@endsection
