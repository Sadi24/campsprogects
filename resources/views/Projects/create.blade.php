@extends('layouts.app')
@section('content')
    <section class="w-100 card d-flex justify-content-center mx-3">

        <form style="padding: 30px;" action="{{ route('projects.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-6 py-2">
                    <label for="PROJECT_NAME" class="form-label">اسم المشروع </label>
                    <input type="text" id="PROJECT_NAME" name="PROJECT_NAME" class="form-control"
                        placeholder="اسم المشروع">
                </div>
                <div class="col-6 py-2">
                    <label for="FULL_NAME" class="form-label label-custom-style"> حالة المشروع </label>
                    <select class="form-select" name="PROJECT_STATUS" aria-label="Default select example">
                        <option value="1">نشط</option>
                        <option value="2">غير نشط</option>
                    </select>
                </div>

            </div>
            <div class="row">

                <div class="col-6 py-2">
                    <label for="STARTIND_DATE" class="form-label label-custom-style">تاريخ البداية </label>
                    <input type="date" class="form-control" id="STARTIND_DATE" name="STARTIND_DATE">
                </div>
                <div class="col-6 py-2">
                    <label for="FULL_NAME" class="form-label label-custom-style">تاريخ النهاية </label>
                    <input type="date" class="form-control" id="ENDING_DATE" name="ENDING_DATE">
                </div>

            </div>
            <div class="row">
                <div class="col-6 py-2">
                    <label for="FULL_NAME" class="form-label">الكمية الكلية </label>
                    <input type="number" class="form-control" id="TOTAL_QUANTITY" name="TOTAL_QUANTITY">

                    {{-- <select class="form-select" name="camp_ids[]" id="camp_id" multiple  aria-label="Default select example">
                        @foreach ($camps as $camp)
                            <option value="{{ $camp->id }}">
                                {{ $camp->CAMP_NAME }}
                            </option>
                        @endforeach
                    </select> --}}
                </div>
                <div class="col-6 py-2">
                    <label for="ID_NUMBER" class="form-label label-custom-style">وصف المشروع </label>
                    <textarea id="PROJECT_DESC" name="PROJECT_DESC" class="form-control" placeholder="أضف ملاحظات (اختياري)" rows="4"></textarea>
                </div>

            </div>
            <div class="d-flex justify-content-center">
                <button class="btn btn-success mt-3">اضافة</button>
            </div>



            </div>
        </form>

        <script>
            $(document).ready(function() {

                function validateField(field) {
                    field.next('.error-msg').remove();
                    field.removeClass('is-invalid');

                    let id = field.attr('id');
                    let value = field.val().trim();
                    let isValid = true;

                    if (id === 'PROJECT_NAME' && value === '') {
                        field.addClass('is-invalid')
                            .after('<small class="text-danger error-msg">اسم المشروع مطلوب</small>');
                        isValid = false;
                    }

                    if (id === 'STARTIND_DATE' && value === '') {
                        field.addClass('is-invalid')
                            .after('<small class="text-danger error-msg">تاريخ البداية مطلوب</small>');
                        isValid = false;
                    }

                    if (id === 'ENDING_DATE') {
                        if (value === '') {
                            field.addClass('is-invalid')
                                .after('<small class="text-danger error-msg">تاريخ النهاية مطلوب</small>');
                            isValid = false;
                        } else {
                            let startDate = $('#STARTIND_DATE').val();
                            if (startDate && value < startDate) {
                                field.addClass('is-invalid')
                                    .after(
                                        '<small class="text-danger error-msg">تاريخ النهاية يجب أن يكون بعد تاريخ البداية</small>'
                                        );
                                isValid = false;
                            }
                        }
                    }

                    return isValid;
                }

                // Live validation عند الكتابة أو تغيير القيمة
                $('#PROJECT_NAME, #STARTIND_DATE, #ENDING_DATE').on('input change', function() {
                    validateField($(this));
                });

                $('select[name="PROJECT_STATUS"]').on('change', function() {
                    $(this).next('.error-msg').remove();
                    $(this).removeClass('is-invalid');
                    if (!$(this).val()) {
                        $(this).addClass('is-invalid')
                            .after('<small class="text-danger error-msg">حالة المشروع مطلوبة</small>');
                    }
                });

                // $('#camp_id').on('change', function() {
                //     $(this).next('.error-msg').remove();
                //     $(this).removeClass('is-invalid');
                //     if (!$(this).val() || $(this).val().length === 0) {
                //         $(this).addClass('is-invalid')
                //             .after('<small class="text-danger error-msg">اختر مخيم واحد على الأقل</small>');
                //     }
                // });

                // عند الإرسال
                $('form').submit(function(e) {
                    e.preventDefault();
                    let isValid = true;

                    $('#PROJECT_NAME, #STARTIND_DATE, #ENDING_DATE').each(function() {
                        if (!validateField($(this))) isValid = false;
                    });

                    if (!$('select[name="PROJECT_STATUS"]').val()) {
                        $('select[name="PROJECT_STATUS"]').addClass('is-invalid')
                            .after('<small class="text-danger error-msg">حالة المشروع مطلوبة</small>');
                        isValid = false;
                    }

                    // if (!$('#camp_id').val() || $('#camp_id').val().length === 0) {
                    //     $('#camp_id').addClass('is-invalid')
                    //         .after('<small class="text-danger error-msg">اختر مخيم واحد على الأقل</small>');
                    //     isValid = false;
                    // }

                    if (isValid) this.submit();
                });

            });
        </script>


    </section>
@endsection
