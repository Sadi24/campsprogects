@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between">
        <h3>ادارة المشاريع</h3>
        @can('create', App\Models\Project::class)
            <a href="{{ route('projects.create') }}" class="btn btn-primary">+ اضافة مشروع جديد </a>
        @endcan
    </div>
    <div class="container my-5">
        <div class="card shadow">
            <div class="card-header text-center bg-primary text-white">
                <h3>قائمة المشاريع</h3>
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
                            <th>المشروع</th>
                            <th>وصف المشروع</th>
                            <th>تاريخ البداية</th>
                            <th>تاريخ النهاية</th>
                            <th>حالة المشروع</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                            <tr>
                                <td>{{ $project->PROJECT_NAME }}</td>
                                <td>{{ $project->PROJECT_DESC }}</td>
                                <td>{{ $project->STARTIND_DATE }}</td>
                                <td>{{ $project->ENDING_DATE }}</td>
                                <td>
                                    @if ($project->PROJECT_STATUS == 1)
                                        <span class="badge bg-success">نشط</span>
                                    @else
                                        <span class="badge bg-danger">غير نشط</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        @can('addBentoProject', $project)
                                            <a data-id="{{ $project->id }}" class="text-primary assignmodal"
                                                title="اضافة مستفيد على المشروع">
                                                <i class="fa-solid fa-plus"></i>
                                            </a>
                                        @endcan

                                        {{-- أيقونة تعديل --}}
                                        @can('update', $project)
                                            <a class="text-primary edit-btn" data-id="{{ $project->id }}" title="تعديل">
                                                <i class="fas fa-edit fa-lg"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $project)
                                            {{-- أيقونة حذف --}}
                                            <a class="btn p-0 text-danger delete-btn" data-id="{{ $project->id }}"
                                                title="حذف">
                                                <i class="fas fa-trash-alt fa-lg"></i>
                                            </a>
                                        @endcan

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">لا توجد مشاريع</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="card-footer d-flex justify-content-center">
                {{ $projects->links('pagination::bootstrap-5') }}
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalTitle"></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modal-body">
                        <form method="POST" id="editProjectForm">
                            @csrf
                            <div class="row">
                                <div class="col-6 py-2">
                                    <label for="PROJECT_NAME" class="form-label">اسم المشروع </label>
                                    <input type="text" id="PROJECT_NAME" name="PROJECT_NAME" class="form-control"
                                        placeholder="اسم المشروع">
                                </div>
                                <div class="col-6 py-2">
                                    <label for="PROJECT_STATUS" class="form-label label-custom-style"> حالة المشروع </label>
                                    <select class="form-select" name="PROJECT_STATUS" id="PROJECT_STATUS"
                                        aria-label="Default select example">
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
                                    <label for="ID_NUMBER" class="form-label label-custom-style">وصف المشروع </label>
                                    <textarea id="PROJECT_DESC" name="PROJECT_DESC" class="form-control" placeholder="أضف ملاحظات (اختياري)" rows="4"></textarea>

                                </div>
                                <div class="col-6 py-2">
                                    <label for="FULL_NAME" class="form-label">الكمية الكلية </label>
                                    <input type="number" class="form-control" id="TOTAL_QUANTITY" name="TOTAL_QUANTITY">
                                </div>

                            </div>
                    </div>
                    </form>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" id="closeModal" data-bs-dismiss="modal"></button>
                        <button type="button" class="btn btn-primary" id="saveProject"></button>
                    </div>
                </div>

            </div>
        </div>
        <div class="modal fade" id="assignCampAndBeneficiariesModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <form id="assignForm">
                    @csrf

                    <input type="hidden" name="project_id" id="project_id">

                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">إضافة مخيم ومستفيدين للمشروع</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            {{-- اختيار المخيم --}}
                            <div class="mb-3">
                                <label class="form-label">المخيم</label>
                                <select name="camp_id" id="campSelect" class="form-control select2" required>
                                    <option value="">-- اختر المخيم --</option>
                                    @foreach ($camps as $camp)
                                        <option value="{{ $camp->id }}">
                                            {{ $camp->CAMP_NAME }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- checkbox --}}
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="auto_assign" name="auto_assign"
                                    value="1">
                                <label class="form-check-label" for="auto_assign">
                                    إضافة جميع مستفيدي المخيم تلقائيًا
                                </label>
                            </div>

                            {{-- الحقول اليدوية --}}
                            <div id="manual-fields">

                                <div class="mb-3">
                                    <label class="form-label">الكمية المخصصة للمخيم</label>
                                    <input type="number" name="quantity" id="quantity" class="form-control"
                                        min="1">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">المستفيدون</label>
                                    <select name="beneficiaries[]" id="beneficiariesSelect" class="form-control select2"
                                        multiple>
                                    </select>

                                    <small class="text-muted">
                                        يمكنك اختيار أكثر من مستفيد
                                    </small>
                                </div>

                            </div>

                            <div class="alert alert-danger d-none" id="assignError"></div>

                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">حفظ</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                إغلاق
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>


    </div>

    </div>

    </div>

    <script>
        $(document).ready(function() {

            let projectId = null;

            // فتح المودال وتحديد المشروع
            $('body').on('click', '.assignmodal', function() {
                projectId = $(this).data('id');
                $('#project_id').val(projectId);

                $('#assignCampAndBeneficiariesModal').modal('show');
            });

            // إظهار / إخفاء الحقول اليدوية
            $('#auto_assign').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#manual-fields').hide();
                    $('#quantity').val('');
                    $('#beneficiariesSelect').val(null).trigger('change');
                } else {
                    $('#manual-fields').show();
                }
            });

            // عند تغيير المخيم → جلب المستفيدين
            // $('#campSelect').on('change', function() {
            //     let campId = $(this).val();

            //     $('#beneficiariesSelect').empty().trigger('change');

            //     if (!campId) return;

            //     $.ajax({
            //         url: '/camps/' + campId + '/beneficiaries',
            //         type: 'GET',
            //         success: function(data) {
            //             let options = '';

            //             data.forEach(function(b) {
            //                 options += `<option value="${b.id}">
            //             ${b.HEAD_OF_FAMILY_NAME}
            //         </option>`;
            //             });

            //             $('#beneficiariesSelect')
            //                 .html(options)
            //                 .trigger('change');
            //         }
            //     });
            // });

            // إرسال الفورم
            $('#assignForm').on('submit', function(e) {
                e.preventDefault();

                $('#assignError').addClass('d-none').text('');

                $.ajax({
                    url: "{{ route('projects.assignCampAndBeneficiaries') }}",
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(res) {

                        $('#assignCampAndBeneficiariesModal').modal('hide');

                        $('#assignForm')[0].reset();
                        $('#campSelect').val(null).trigger('change');
                        $('#beneficiariesSelect').val(null).trigger('change');

                        $('#manual-fields').show();

                        Swal.fire({
                            icon: 'success',
                            title: 'تمت العملية بنجاح',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        let msg = xhr.responseJSON?.message ?? 'حدث خطأ غير متوقع';
                        $('#assignError')
                            .removeClass('d-none')
                            .text(msg);
                    }
                });
            });


            $('body').on('click', '.edit-btn', function() {
                var project_id = $(this).data('id');
                $('#exampleModal').modal('show')
                $.get(`/projects/${project_id}/edit`, function(data) {
                    $('#modalTitle').html("تعديل المشروع")
                    $("#closeModal").html("اغلاق")
                    $('#saveProject').html('حفظ التعدبلات')
                    $('#PROJECT_NAME').val(data.PROJECT_NAME);
                    $('#PROJECT_STATUS').val(String(data.PROJECT_STATUS)).trigger('change');
                    $('#STARTIND_DATE').val(data.STARTIND_DATE);
                    $('#ENDING_DATE').val(data.ENDING_DATE);
                    $('#PROJECT_DESC').val(data.PROJECT_DESC);
                    $('#TOTAL_QUANTITY').val(data.TOTAL_QUANTITY);
                })
                $('#saveProject').click(function() {
                    $.ajax({
                        method: 'PUT',
                        data: $('#editProjectForm').serialize(),
                        url: `/projects/${project_id}`,
                        success: function(response) {
                            // اغلاق المودال ومسح القيم
                            $('#exampleModal').modal('hide');
                            $('#editProjectForm')[0].reset();
                            console.log(response)
                            // response يجب أن يكون array من المشاريع المحدثة
                            var projects = response.data
                                .data; // مثال: { projects: [...] }

                            var tbody = '';
                            if (projects.length > 0) {
                                projects.forEach(function(project) {
                                    var statusBadge = project.PROJECT_STATUS ==
                                        1 ?
                                        '<span class="badge bg-success">نشط</span>' :
                                        '<span class="badge bg-danger">غير نشط</span>';

                                    tbody += `<tr>
                                <td>${project.PROJECT_NAME}</td>
                                <td>${project.PROJECT_DESC ?? ''}</td>
                                <td>${project.STARTIND_DATE}</td>
                                <td>${project.ENDING_DATE}</td>
                                <td>${statusBadge}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a  data-id=${project.id}
                                            class="text-primary assignmodal" title="اضافة مستفيد على المشروع">
                                           <i class="fa-solid fa-plus"></i>
                                        </a>
                                        <a class="text-primary edit-btn" data-id="${project.id}" title="تعديل">
                                           <i class="fas fa-edit fa-lg"></i>
                                        </a>
                                        <a class="btn p-0 text-danger delete-btn" data-id="${project.id}"
                                                title="حذف">
                                                <i class="fas fa-trash-alt fa-lg"></i>
                                            </a>
                                    </div>
                                </td>
                            </tr>`;
                                });
                            } else {
                                tbody = '<tr><td colspan="6">لا توجد مشاريع</td></tr>';
                            }

                            // تحديث الـ tbody للجدول كامل
                            $('table tbody').html(tbody);
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }


                    });
                })
            });
        });
        $(document).ready(function() {

            $('body').on('click', '.delete-btn', function() {

                var project_id = $(this).data('id');
                let html = `<form id="deleteform">
                    @csrf
                    هل انت متأكد من عملية الحذف؟

                    </form>`
                $('#exampleModal').modal('show')
                $('#modalTitle').html("حذف المشروع")
                $("#closeModal").html("اغلاق")
                $('#saveProject').html('حفظ التعدبلات')
                $('#modal-body').html(html)
                $('#saveProject').click(function() {
                    $.ajax({
                        method: 'delete',
                        data: $('#deleteform').serialize(),
                        url: `/projects/${project_id}`,
                        success: function(response) {
                            // اغلاق المودال ومسح القيم
                            $('#exampleModal').modal('hide');
                            $('#deleteform')[0].reset();
                            console.log(response)
                            // response يجب أن يكون array من المشاريع المحدثة
                            var projects = response.data.data;
                            var tbody = '';
                            if (projects.length > 0) {
                                projects.forEach(function(project) {
                                    var statusBadge = project.PROJECT_STATUS ==
                                        1 ?
                                        '<span class="badge bg-success">نشط</span>' :
                                        '<span class="badge bg-danger">غير نشط</span>';

                                    tbody += `<tr>
                                <td>${project.PROJECT_NAME}</td>
                                <td>${project.PROJECT_DESC ?? ''}</td>
                                <td>${project.STARTIND_DATE}</td>
                                <td>${project.ENDING_DATE}</td>
                                <td>${statusBadge}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a data-id=${project.id}
                                           class="text-primary assignmodal" title="اضافة مستفيد على المشروع">
                                           <i class="fa-solid fa-plus"></i>
                                        </a>
                                        <a class="text-primary edit-btn" data-id="${project.id}" title="تعديل">
                                           <i class="fas fa-edit fa-lg"></i>
                                        </a>
                                        <a class="btn p-0 text-danger delete-btn" data-id="${project.id}"
                                                title="حذف">
                                                <i class="fas fa-trash-alt fa-lg"></i>
                                            </a>
                                    </div>
                                </td>
                            </tr>`;
                                });
                            } else {
                                tbody = '<tr><td colspan="6">لا توجد مشاريع</td></tr>';
                            }

                            // تحديث الـ tbody للجدول كامل
                            $('table tbody').html(tbody);
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }


                    });
                })
            });
            // تفعيل Select2

        });
        $(document).ready(function() {



            $('#beneficiariesSelect').select2({
                dropdownParent: $('#assignCampAndBeneficiariesModal'),
                width: '100%'
            });

            $('#campSelect').on('change', function() {

                let campId = $(this).val();
                let beneficiaries = $('#beneficiariesSelect');
                // إعادة تعيين Select2 بشكل صحيح
                beneficiaries.empty().trigger('change');

                if (!campId) return;

                $.ajax({
                    url: "{{ route('camps.beneficiaries') }}",
                    type: "post",
                    data: {
                        _token: '{{ csrf_token() }}',
                        camp_id: campId
                    },

                    beforeSend: function() {
                        beneficiaries
                            .append(new Option('جاري التحميل...', '', false, false))
                            .trigger('change');
                    },

                    success: function(data) {
                        console.log(data, "data")
                        beneficiaries.empty();

                        if (!data || data.length === 0) {
                            beneficiaries.append(
                                new Option('لا يوجد مستفيدون', '', false, false)
                            );
                        } else {
                            $.each(data, function(i, b) {
                                beneficiaries.append(
                                    new Option(b.name, b.id, false, false)
                                );
                            });
                        }

                        beneficiaries.trigger('change');
                    },

                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            });

        });
    </script>
@endsection
