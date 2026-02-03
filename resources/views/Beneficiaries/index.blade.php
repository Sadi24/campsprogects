@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between">
        <h3>ادارة المستفيدين</h3>
        @can('create', App\Models\Beneficiary::class)
            <a href="{{ route('beneficiaries.create') }}" class="btn btn-primary">+ اضافة مستفيد جديد </a>
        @endcan
    </div>

    <div class="container my-5">
        <div class="card shadow">
            <div class="card-header text-center bg-primary text-white">
                <h3>قائمة المستفيدين</h3>
            </div>

            {{-- رسالة النجاح --}}
            @if (session('success'))
                <div class="alert alert-success text-center my-2">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover text-center">
                    <thead class="table-light">
                        <tr>
                            <th>اسم المستفيد</th>
                            <th>رقم الهوية</th>
                            <th>رقم جوال المستفيد </th>
                            <th>عدد الافراد</th>
                            <th>المخيم </th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($beneficiaries as $beneficiary)
                            <tr id="beneficiary-row-{{ $beneficiary->id }}">
                                <td>{{ $beneficiary->HEAD_OF_FAMILY_NAME }}</td>
                                <td>{{ $beneficiary->ID_NUM }}</td>
                                <td>{{ $beneficiary->PHONE_NUMBER }}</td>
                                <td>{{ $beneficiary->NUMBER_OF_MEMBERS }}</td>
                                <td>{{ $beneficiary->camp ? $beneficiary->camp->CAMP_NAME : '-' }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        @can('update', $beneficiary)
                                            {{-- أيقونة تعديل --}}
                                            <a class="text-primary edit-btn" data-id="{{ $beneficiary->id }}" title="تعديل">
                                                <i class="fas fa-edit fa-lg"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $beneficiary)
                                            {{-- أيقونة حذف --}}
                                            <a class="text-danger delete-btn" data-id="{{ $beneficiary->id }}" title="حذف">
                                                <i class="fas fa-trash-alt fa-lg"></i>

                                            </a>
                                        @endcan

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">لا يوجد مستفيدين </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="card-footer d-flex justify-content-center">
                {{ $beneficiaries->links('pagination::bootstrap-5') }}
            </div>
        </div>
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalTitle"></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modal-body">
                        <form style="padding: 30px;" id="editBenForm" method="POST">
                            <meta name="csrf-token" content="{{ csrf_token() }}">
                            <div class="row">
                                <div class="col-4">
                                    <label for="HEAD_OF_FAMILY_NAME" class="form-label">اسم رب الاسرة </label>
                                    <input type="text" id="HEAD_OF_FAMILY_NAME" name="HEAD_OF_FAMILY_NAME"
                                        class="form-control" placeholder="اسم رب الاسرة">
                                </div>
                                <div class="col-4">
                                    <label for="ID_NUMBER" class="form-label">رقم الهوية</label>
                                    <input type="text" class="form-control" id="ID_NUM" name="ID_NUM"
                                        placeholder="رقم الهوية">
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
                                    <input type="text" id="NUMBER_OF_MEMBERS" name="NUMBER_OF_MEMBERS"
                                        class="form-control" placeholder="عدد الافراد">
                                </div>
                                <div class="col-4">
                                    <label for="GENDER" class="form-label">الجنس</label>
                                    <select class="form-control" id="GENDER" name="GENDER"
                                        aria-label="Default select example">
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
                                    <input type="text" class="form-control" id="WIFE_NAME" name="WIFE_NAME"
                                        placeholder="اسم الزوجة">
                                </div>
                                <div class="col-4">
                                    <label for="WIFE_ID_NUM" class="form-label">رقم هوية الزوجة </label>
                                    <input type="text" class="form-control" id="WIFE_ID_NUM" name="WIFE_ID_NUM"
                                        placeholder="رقم هوية الزوجة">
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <label for="camp_id" class="form-label">المخيم </label>
                                    <select class="form-select" name="camp_id" id="camp_id"
                                        aria-label="Default select example">
                                        @foreach ($camps as $camp)
                                            <option value="{{ $camp->id }}">
                                                {{ $camp->CAMP_NAME }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-4">
                                    <label for="ADDRESS" class="form-label">العنوان بالتفصيل</label>
                                    <input type="text" class="form-control" id="ADDRESS" name="ADDRESS">
                                </div>
                                <div class="col-4">
                                    <label for="BENFICIARY_STATUS" class="form-label label-custom-style"> حالة المستفيد
                                    </label>
                                    <select class="form-select" id="BENFICIARY_STATUS" name="BENFICIARY_STATUS"
                                        aria-label="Default select example">
                                        <option value="1">نشظ</option>
                                        <option value="2">غير نشط</option>
                                    </select>
                                </div>


                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <label for="EMAIL" class="form-label label-custom-style">البريد الإلكتروني
                                        (اختياري)
                                    </label>
                                    <input type="text" id="EMAIL" name="EMAIL" class="form-control"
                                        placeholder="البريد الالكتروني">
                                </div>
                                <div class="col-4">
                                    <label for="NOTES" class="form-label label-custom-style">ملاحظات </label>
                                    <textarea id="NOTES" name="NOTES" class="form-control" placeholder="أضف ملاحظات (اختياري)" rows="4"></textarea>

                                </div>

                            </div>
                        </form>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" id="closeModal"
                            data-bs-dismiss="modal"></button>
                        <button type="button" class="btn btn-primary" id="saveBeneficiary"></button>
                    </div>
                </div>
            </div>
        </div>
        <script>
            function deleteBeneficiary(id) {
                // رسالة تأكيد قبل الحذف
                Swal.fire({
                    title: 'هل أنت متأكد؟',
                    text: "لن تستطيع التراجع بعد الحذف!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'نعم، احذف!',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // تنفيذ الحذف عبر AJAX
                        $.ajax({
                            url: '/beneficiaries/' + id,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: response.success ? 'success' : 'error',
                                    title: response.success ? 'تم الحذف!' : 'خطأ',
                                    text: response.message,
                                    timer: 3000,
                                    showConfirmButton: false
                                });

                                if (response.success) {
                                    // إزالة الصف من الجدول مباشرة
                                    $('#beneficiary-row-' + id).remove();
                                }
                            },
                            error: function(xhr) {
                                let res = xhr.responseJSON;
                                Swal.fire({
                                    icon: 'error',
                                    title: 'خطأ',
                                    text: res && res.message ? res.message : 'حدث خطأ غير متوقع',
                                });
                            }
                        });
                    }
                });
            }
            $(document).ready(function() {
                let beneficiary_id = null;

                // فتح المودال + جلب البيانات
                $('body').on('click', '.edit-btn', function() {

                    beneficiary_id = parseInt($(this).data('id'), 10);

                    $('#exampleModal').modal('show');

                    $.get(`/beneficiaries/${beneficiary_id}/edit`, function(data) {

                        $('#modalTitle').text('تعديل مستفيد');
                        $('#closeModal').text('إغلاق');
                        $('#saveBeneficiary').text('حفظ التعديلات');

                        $('#HEAD_OF_FAMILY_NAME').val(data.HEAD_OF_FAMILY_NAME ?? '');
                        $('#ID_NUM').val(data.ID_NUM ?? '');
                        $('#DATE_OF_BIRTH').val(data.DATE_OF_BIRTH ?? '');
                        $('#PHONE_NUMBER').val(data.PHONE_NUMBER ?? '');
                        $('#NUMBER_OF_MEMBERS').val(data.NUMBER_OF_MEMBERS ?? '');
                        $('#GENDER').val(String(data.GENDER ?? ''));
                        $('#MARITAL_STATUS').val(String(data.MARITAL_STATUS ?? ''));
                        $('#WIFE_NAME').val(data.WIFE_NAME ?? '');
                        $('#WIFE_ID_NUM').val(data.WIFE_ID_NUM ?? '');
                        $('#camp_id').val(data.camp_id ?? '');
                        $('#ADDRESS').val(data.ADDRESS ?? '');
                        $('#BENFICIARY_STATUS').val(String(data.BENFICIARY_STATUS ?? ''));
                        $('#EMAIL').val(data.EMAIL ?? '');
                        $('#NOTES').val(data.NOTES ?? '');

                    });
                });

                // حفظ التعديلات
                $('#saveBeneficiary').on('click', function() {

                    if (!beneficiary_id) {
                        alert('ID غير صحيح');
                        return;
                    }

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        url: `/beneficiaries/${beneficiary_id}`,
                        method: 'POST',
                        data: $('#editBenForm').serialize() + '&_method=PUT',
                        success: function(response) {

                            $('#exampleModal').modal('hide');
                            $('#editBenForm')[0].reset();

                            let beneficiaries = response.data.data;
                            let tbody = '';

                            if (beneficiaries.length > 0) {
                                beneficiaries.forEach(function(beneficiary) {
                                    tbody += `
                        <tr>
                            <td>${beneficiary.HEAD_OF_FAMILY_NAME}</td>
                            <td>${beneficiary.ID_NUM ?? ''}</td>
                            <td>${beneficiary.PHONE_NUMBER}</td>
                            <td>${beneficiary.NUMBER_OF_MEMBERS}</td>
                            <td>${beneficiary.camp?.CAMP_NAME ?? ''}</td>
                            <td>
                                <a class="text-primary edit-btn" data-id="${beneficiary.id}">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a class="text-danger delete-btn" data-id="${beneficiary.id}">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>`;
                                });
                            } else {
                                tbody = `<tr><td colspan="6">لا يوجد بيانات</td></tr>`;
                            }

                            $('table tbody').html(tbody);
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                });
                $('body').on('click', '.delete-btn', function() {
                    var ben_id = $(this).data('id');
                    deleteBeneficiary(ben_id)

                })

            });
        </script>
    @endsection
