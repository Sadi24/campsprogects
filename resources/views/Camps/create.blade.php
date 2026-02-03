@extends('layouts.app')
@section('content')

    <section class="w-100 card d-flex justify-content-center mx-3">
        <form style="padding: 30px;" id="camp_form" method="POST" action="{{ route('camps.store') }}" enctype="multipart/form-data">

            @csrf
            <div class="row">
                <div class="col-6 py-2">
                    <label for="FULL_NAME" class="form-label label-custom-style"> اسم المخيم </label>
                    <input type="text" id="CAMP_NAME" name="CAMP_NAME" class="form-control" placeholder="اسم المخيم">
                </div>
                <div class="col-6 py-2">
                    <label for="CAMP_REPRESENTATOR" class="form-label label-custom-style"> اسم المندوب </label>
                    <input type="text" id="CAMP_REPRESENTATOR" name="CAMP_REPRESENTATOR" class="form-control"
                        placeholder="اسم المندوب">

                </div>
            </div>
            <div class="row">
                <div class="col-6 py-2">
                    <label for="CAMP_REPRESENTATOR_PHONE" class="form-label label-custom-style"> رقم جوال المندوب </label>
                    <input type="text" name="CAMP_REPRESENTATOR_PHONE" id="CAMP_REPRESENTATOR_PHONE" class="form-control"
                        placeholder="رقم جوال المندوب">

                </div>
                <div class="col-6 py-2">
                    <label for="SECOND_CAMP_REPRESENTATOR_PHONE" class="form-label label-custom-style">رقم جوال بديل</label>
                    <input type="text" name="SECOND_CAMP_REPRESENTATOR_PHONE" id="SECOND_CAMP_REPRESENTATOR_PHONE"
                        class="form-control" placeholder="رقم جوال بديل">
                </div>

            </div>
            <div class="row">
                <div class="col-6 py-2">
                    <label for="CAMP_ADRESS" class="form-label label-custom-style">عنوان المخيم بالكامل </label>
                    <input type="text" id="CAMP_ADRESS" name="CAMP_ADRESS" class="form-control"
                        placeholder="عنوان المخيم بالكامل ">
                </div>
                <div class="col-6 py-2">
                    <label for="CAMP_LOCATION" class="form-label label-custom-style"> موقع المخيم </label>
                    <input type="text" id="CAMP_LOCATION" name="CAMP_LOCATION" class="form-control"
                        placeholder="موقع المخيم">

                </div>
            </div>
            <div class="row">

                <div class="col-6 py-2">
                    <label for="NOTES" class="form-label label-custom-style"> ملاحظات </label>
                    <textarea id="NOTES" name="NOTES" class="form-control" placeholder="أضف ملاحظات (اختياري)" rows="4"></textarea>
                </div>
                <div class="col-6 py-2">
                    <label class="form-label fw-bold">ارفع ملف Excel (XLSX)</label>

                    <div class="input-group">
                        <input type="file" class="form-control" id="beneficiaries_file"  name="beneficiaries_file"  accept=".xlsx,.xls">
                        <label class="input-group-text" for="xlsxFile">رفع</label>
                    </div>

                    <!-- مكان عرض اسم الملف -->
                    <div id="fileName" class="mt-2 text-success fw-bold"></div>
                    <div id="msg" class="mt-2 fw-bold"></div>

                </div>


            </div>

            <div class="d-flex justify-content-center">
                <button class="btn btn-success mt-3" type="submit">اضافة</button>

            </div>



            </div>
        </form>


    </section>
    <script>
$(document).ready(function(){

    function validateField(field) {
        field.next('.error-msg').remove();
        field.removeClass('is-invalid');

        let id = field.attr('id');
        let value = field.val().trim();
        let isValid = true;

        if ((id === 'CAMP_NAME' || id === 'CAMP_REPRESENTATOR' || id === 'CAMP_ADRESS' || id === 'CAMP_LOCATION') && value === '') {
            field.addClass('is-invalid')
                .after('<small class="text-danger error-msg">هذا الحقل مطلوب</small>');
            isValid = false;
        }

        if (id === 'CAMP_REPRESENTATOR_PHONE' && value === '') {
            field.addClass('is-invalid')
                .after('<small class="text-danger error-msg">رقم جوال المندوب مطلوب</small>');
            isValid = false;
        } else if (id === 'CAMP_REPRESENTATOR_PHONE' && !/^\d{9,10}$/.test(value)) {
            field.addClass('is-invalid')
                .after('<small class="text-danger error-msg">رقم الجوال غير صحيح</small>');
            isValid = false;
        }

        return isValid;
    }

    // Live validation عند الكتابة
    $('#CAMP_NAME, #CAMP_REPRESENTATOR, #CAMP_ADRESS, #CAMP_LOCATION, #CAMP_REPRESENTATOR_PHONE, #SECOND_CAMP_REPRESENTATOR_PHONE').on('input change', function(){
        validateField($(this));
    });

    // عرض اسم الملف عند الاختيار
    $('#beneficiaries_file').on('change', function(){
        $('#fileName').text(this.files[0]?.name || '');
        $('#msg').text('');
        if(this.files.length && !['application/vnd.ms-excel','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'].includes(this.files[0].type)){
            $('#msg').text('نوع الملف غير مدعوم، الرجاء رفع XLS أو XLSX');
            $(this).val('');
        }
    });

    // عند إرسال الفورم
    $('#camp_form').submit(function(e){
        e.preventDefault();
        let isValid = true;

        $('#CAMP_NAME, #CAMP_REPRESENTATOR, #CAMP_ADRESS , #CAMP_REPRESENTATOR_PHONE').each(function(){
            if(!validateField($(this))) isValid = false;
        });



        if(isValid) this.submit();
    });

});
</script>
@endsection
