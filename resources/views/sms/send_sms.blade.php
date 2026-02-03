@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h2>إرسال رسائل للمستفيدين</h2>

        <form id="smsForm">
            @csrf
            <div class="mb-3">
                <label for="project_id" class="form-label">اختر المشروع</label>
                <select name="project_id" id="project_id" class="form-select" required>
                    <option value="">اختر المشروع</option>
                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->PROJECT_NAME }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="camp_id" class="form-label">اختر المخيم (اختياري)</label>
                <select name="camp_id" id="camp_id" class="form-select">
                    <option value="">كل المخيمات</option>
                    @foreach ($camps as $camp)
                        <option value="{{ $camp->id }}">{{ $camp->CAMP_NAME }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <p>عدد المستفيدين الذين ستصلهم الرسائل: <span id="beneficiary-count">0</span></p>
            </div>

            <div class="mb-3">
                <table class="table table-bordered" id="beneficiaries-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم رب الأسرة</th>
                            <th>رقم الهاتف</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="3" class="text-center">لا يوجد مستفيدون محددون</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <button type="submit" class="btn btn-primary">إرسال الرسائل</button>
        </form>
    </div>
    <script>
        $(document).ready(function() {

            function updateBeneficiaryList() {
                let project_id = $('#project_id').val();
                let camp_id = $('#camp_id').val();
                console.log("ghjksdfghjkl")

                if (project_id) {
                    $.ajax({
                        url: "{{ route('sms.count') }}",
                        method: "GET",
                        data: {
                            project_id: project_id,
                            camp_id: camp_id
                        },
                        success: function(response) {
                            $('#beneficiary-count').text(response.count);
                            let tbody = $('#beneficiaries-table tbody');
                            tbody.empty();
                            if (response.count > 0) {
                                $.each(response.beneficiaries, function(index, beneficiary) {
                                    tbody.append('<tr><td>' + (index + 1) + '</td><td>' +
                                        beneficiary.HEAD_OF_FAMILY_NAME + '</td><td>' +
                                        beneficiary.PHONE_NUMBER + '</td></tr>');
                                });
                            } else {
                                tbody.append(
                                    '<tr><td colspan="3" class="text-center">لا يوجد مستفيدون محددون</td></tr>'
                                    );
                            }
                        }
                    });
                } else {
                    $('#beneficiary-count').text(0);
                    $('#beneficiaries-table tbody').html(
                        '<tr><td colspan="3" class="text-center">لا يوجد مستفيدون محددون</td></tr>');
                }
            }

            $('#project_id, #camp_id').change(updateBeneficiaryList);

            $('#smsForm').on('submit', function(e) {
                e.preventDefault();
                let formData = $(this).serialize();
                $.ajax({
                    url: "{{ route('sms.send') }}",
                    method: "POST",
                    data: formData,
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'تم الإرسال!',
                            text: response.message,
                            timer: 3000,
                            showConfirmButton: false
                        });
                        updateBeneficiaryList();
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        let errorMsg = '';
                        $.each(errors, function(key, value) {
                            errorMsg += value[0] + '\n';
                        });
                        Swal.fire({
                            icon: 'error',
                            title: 'حدث خطأ',
                            text: errorMsg
                        });
                    }
                });
            });
        });
    </script>
@endsection
