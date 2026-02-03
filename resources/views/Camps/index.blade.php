@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between">
        <h3>نظام إدارة بيانات المخيمات — إدارة المخيمات</h3>
        @can('create', App\Models\Camp::class)
            <a href="{{ route('camps.create') }}" class="btn btn-primary">+ اضافة مخيم جديد </a>
        @endcan
    </div>
    <div class="container my-5">
        <div class="card shadow">
            <div class="card-header text-center bg-primary text-white">
                <h3>قائمة المخيمات</h3>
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
                            <th>اسم المخيم</th>
                            <th>اسم المندوب </th>
                            <th>رقم جوال المندوب</th>
                            <th>عنوان المخيم</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($camps as $camp)
                            <tr id="camp-row-{{ $camp->id }}" >
                                <td>{{ $camp->CAMP_NAME }}</td>
                                <td>{{ $camp->CAMP_REPRESENTATOR }}</td>
                                <td>{{ $camp->CAMP_REPRESENTATOR_PHONE }}</td>
                                <td>{{ $camp->CAMP_ADRESS }}</td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        @can('update', $camp)
                                            {{-- أيقونة تعديل --}}
                                            <a data-id="{{ $camp->id }}" class="text-primary edit-btn" title="تعديل">
                                                <i class="fas fa-edit fa-lg"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $camp)
                                            {{-- أيقونة حذف --}}
                                            <a data-id="{{ $camp->id }}" class="text-danger delete-btn" title="تعديل">
                                                <i class="fas fa-trash-alt fa-lg"></i>
                                            </a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">لا توجد مخيمات</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="card-footer d-flex justify-content-center">
                {{ $camps->links('pagination::bootstrap-5') }}
            </div>
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="modalTitle"></h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body" id="modal-body">
                            <form style="padding: 30px;" id="editCampForm" method="POST">
                            <meta name="csrf-token" content="{{ csrf_token() }}">
                                <div class="row">
                                    <div class="col-6 py-2">
                                        <label for="FULL_NAME" class="form-label label-custom-style"> اسم المخيم </label>
                                        <input type="text" id="CAMP_NAME" name="CAMP_NAME" class="form-control"
                                            placeholder="اسم المخيم">
                                    </div>
                                    <div class="col-6 py-2">
                                        <label for="CAMP_REPRESENTATOR" class="form-label label-custom-style"> اسم المندوب
                                        </label>
                                        <input type="text" id="CAMP_REPRESENTATOR" name="CAMP_REPRESENTATOR"
                                            class="form-control" placeholder="اسم المندوب">

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6 py-2">
                                        <label for="CAMP_REPRESENTATOR_PHONE" class="form-label label-custom-style"> رقم
                                            جوال المندوب </label>
                                        <input type="text" name="CAMP_REPRESENTATOR_PHONE" id="CAMP_REPRESENTATOR_PHONE"
                                            class="form-control" placeholder="رقم جوال المندوب">

                                    </div>
                                    <div class="col-6 py-2">
                                        <label for="SECOND_CAMP_REPRESENTATOR_PHONE"
                                            class="form-label label-custom-style">رقم جوال بديل</label>
                                        <input type="text" name="SECOND_CAMP_REPRESENTATOR_PHONE"
                                            id="SECOND_CAMP_REPRESENTATOR_PHONE" class="form-control"
                                            placeholder="رقم جوال بديل">
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-6 py-2">
                                        <label for="CAMP_ADRESS" class="form-label label-custom-style">عنوان المخيم بالكامل
                                        </label>
                                        <input type="text" id="CAMP_ADRESS" name="CAMP_ADRESS" class="form-control"
                                            placeholder="عنوان المخيم بالكامل ">
                                    </div>
                                    <div class="col-6 py-2">
                                        <label for="CAMP_LOCATION" class="form-label label-custom-style"> موقع المخيم
                                        </label>
                                        <input type="text" id="CAMP_LOCATION" name="CAMP_LOCATION" class="form-control"
                                            placeholder="موقع المخيم">

                                    </div>
                                </div>
                                <div class="row">

                                    <div class="col-6 py-2">
                                        <label for="NOTES" class="form-label label-custom-style"> ملاحظات </label>
                                        <textarea id="NOTES" name="NOTES" class="form-control" placeholder="أضف ملاحظات (اختياري)" rows="4"></textarea>
                                    </div>
                                </div>
                        </div>
                        </form>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" id="closeModal"
                                data-bs-dismiss="modal"></button>
                            <button type="button" class="btn btn-primary" id="saveCamp"></button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>
    <script>
        function deleteCamp(id) {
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
                        url: '/camps/' + id,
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
                                $('#camp-row-' + id).remove();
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
            let camp_id = null;

            // فتح المودال + جلب البيانات
            $('body').on('click', '.edit-btn', function() {

                camp_id = parseInt($(this).data('id'), 10);

                $('#exampleModal').modal('show');

                $.get(`/camps/${camp_id}/edit`, function(data) {

                    $('#modalTitle').text('تعديل مخيم');
                    $('#closeModal').text('إغلاق');
                    $('#saveCamp').text('حفظ التعديلات');

                    $('#CAMP_NAME').val(data.CAMP_NAME ?? '');
                    $('#CAMP_REPRESENTATOR').val(data.CAMP_REPRESENTATOR ?? '');
                    $('#CAMP_REPRESENTATOR_PHONE').val(data.CAMP_REPRESENTATOR_PHONE ?? '');
                    $('#SECOND_CAMP_REPRESENTATOR_PHONE').val(data
                        .SECOND_CAMP_REPRESENTATOR_PHONE ?? '');
                    $('#CAMP_ADRESS').val(data.CAMP_ADRESS ?? '');
                    $('#CAMP_LOCATION').val(String(data.CAMP_LOCATION ?? ''));
                    $('#NOTES').val(String(data.NOTES ?? ''));
                });
            });
            // حفظ التعديلات
            $('#saveCamp').on('click', function() {

                if (!camp_id) {
                    alert('ID غير صحيح');
                    return;
                }

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    url: `/camps/${camp_id}`,
                    method: 'post',
                    data: $('#editCampForm').serialize() + '&_method=PUT',
                    success: function(response) {

                        $('#exampleModal').modal('hide');
                        $('#editCampForm')[0].reset();

                        let beneficiaries = response.data.data;
                        let tbody = '';

                        //     if (beneficiaries.length > 0) {
                        //         beneficiaries.forEach(function(beneficiary) {
                        //             tbody += `
                    // <tr>
                    //     <td>${beneficiary.HEAD_OF_FAMILY_NAME}</td>
                    //     <td>${beneficiary.ID_NUM ?? ''}</td>
                    //     <td>${beneficiary.PHONE_NUMBER}</td>
                    //     <td>${beneficiary.NUMBER_OF_MEMBERS}</td>
                    //     <td>${beneficiary.camp?.CAMP_NAME ?? ''}</td>
                    //     <td>
                    //         <a class="text-primary edit-btn" data-id="${beneficiary.id}">
                    //             <i class="fas fa-edit"></i>
                    //         </a>
                    //         <a class="text-danger delete-btn" data-id="${beneficiary.id}">
                    //             <i class="fas fa-trash"></i>
                    //         </a>
                    //     </td>
                    // </tr>`;
                        //         });
                        //     } else {
                        //         tbody = `<tr><td colspan="6">لا يوجد بيانات</td></tr>`;
                        //     }

                        //     $('table tbody').html(tbody);
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            });
            $('body').on('click', '.delete-btn', function() {
                var camp_id = $(this).data('id');
                deleteCamp(camp_id)

            })

        });
    </script>
@endsection
