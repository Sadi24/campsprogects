@extends('layouts.app')
@section('content')
    <div class="container">
        <h2>فلترة المستفيدين </h2>
        <div class="card">
            <form class="p-3" method="post" enctype="multipart/form-data" action="{{ route('filter.checkExcel') }}" >
                @csrf
                <input type="file" name="file" accept=".xlsx,.xls" required>
                <button class="btn btn-primary">
                    فحص المستفيدين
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
@endsection
