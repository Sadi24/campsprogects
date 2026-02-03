@extends('layouts.app')
@section('content')
    <div class="container">
        <h2>فلترة المستفيدين </h2>
        <div class="card">
            <form class="p-3" method="post" id="filter_form">
                <meta name="csrf-token" content="{{ csrf_token() }}">
                <div class="row">
                    <div class="col-6 py-2">
                        <label for="FULL_NAME" class="form-label label-custom-style"> المشروع </label>
                        <select class="form-select" name="project_id" id="project_id" aria-label="Default select example">
                            <option value="" selected></option>
                            @foreach ($projects as $project)
                                <option value={{ $project->id }}>{{ $project->PROJECT_NAME }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 py-2">
                        <label for="FULL_NAME" class="form-label label-custom-style">المخيم</label>
                        <select class="form-select" name="camp_id" id="camp_id" aria-label="Default select example">
                            <option value="" selected></option>

                            @foreach ($camps as $camp)
                                <option value={{ $camp->id }}>{{ $camp->CAMP_NAME }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                {{-- <div class="row">
                    <div class="col-6 py-2">
                        <input type="checkbox" id="dosentHave" name="dosentHave" checked />
                        <label for="scales">المستفيدين الغير مستفيدين</label>
                    </div>
                </div> --}}
                <div class="d-flex justify-content-center align-items-center mt-4">
                    <button class="btn btn-primary mx-1" id="filter_btn">
                        فلترة
                    </button>
                    <button class="btn btn-success mx-1" id="exportExcel">
                        تصدير execl
                    </button>

                </div>
            </form>
            <div class="card-body table-responsive">
                <table id="beneficiaries_table" class="table table-bordered table-hover text-center" style="display: none;">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>اسم رب الأسرة</th>
                            <th>رقم الهوية</th>
                            <th>رقم الهاتف</th>
                            <th>اسم المشروع </th>
                            <th>اسم المخيم </th>

                        </tr>
                    </thead>
                </table>
            </div>
        </div>

    </div>
    <script>
        $(document).ready(function() {
            let table;
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('#filter_btn').click(function(e) {
                e.preventDefault();

                $.ajax({
                    url: '{{ route('beneficiaries.search') }}',
                    type: 'POST',
                    data: $('#filter_form').serialize(),
                    success: function(response) {
                        $('#beneficiaries_table').show()
                        // إعادة تهيئة DataTable بعد كل طلب
                        if ($.fn.DataTable.isDataTable('#beneficiaries_table')) {
                            $('#beneficiaries_table').DataTable().clear().rows.add(response
                                .data).draw();
                        } else {
                            $('#beneficiaries_table').DataTable({
                                data: response.data,
                                columns: [{
                                        data: 'beneficiary_id',
                                        className: 'text-center'
                                    },
                                    {
                                        data: 'HEAD_OF_FAMILY_NAME',
                                        className: 'text-center'
                                    },
                                    {
                                        data: 'ID_NUM',
                                        className: 'text-center'
                                    },
                                    {
                                        data: 'PHONE_NUMBER',
                                        className: 'text-center'
                                    },
                                    {
                                        data: 'PROJECT_NAME',
                                        className: 'text-center'
                                    },
                                    {
                                        data: 'CAMP_NAME',
                                        className: 'text-center'
                                    },
                                ],
                                language: {
                                    "sEmptyTable": "لا توجد بيانات متاحة في الجدول",
                                    "sInfo": "إظهار _START_ إلى _END_ من أصل _TOTAL_ مدخل",
                                    "sInfoEmpty": "إظهار 0 إلى 0 من أصل 0 مدخل",
                                    "sInfoFiltered": "(منتقاة من مجموع _MAX_ مدخل)",
                                    "sLengthMenu": "إظهار _MENU_ مدخل",
                                    "sLoadingRecords": "جارٍ التحميل...",
                                    "sProcessing": "جارٍ المعالجة...",
                                    "sSearch": "بحث:",
                                    "sZeroRecords": "لم يتم العثور على أي سجلات",
                                    "oPaginate": {
                                        "sFirst": "الأول",
                                        "sLast": "الأخير",
                                        "sNext": "التالي",
                                        "sPrevious": "السابق"
                                    },
                                    "oAria": {
                                        "sSortAscending": ": تفعيل لترتيب العمود تصاعدياً",
                                        "sSortDescending": ": تفعيل لترتيب العمود تنازلياً"
                                    }
                                }

                            });
                        }
                    }
                });
            });
            $('#exportExcel').click(function(e) {
                e.preventDefault();
                console.log($('#filter_form').serialize(),"filterform")
                let params = $('#filter_form').serialize();

                $.ajax({
                    url: '/filter/export',
                    type: 'POST',
                    data: params,
                    xhrFields: {
                        responseType: 'blob'
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(blob) {
                        let link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'beneficiaries.xlsx';
                        link.click();
                    }
                });
            });


        });
    </script>
    </script>
@endsection
