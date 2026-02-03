@extends('layouts.app')
@section('content')
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover text-center">
            <thead class="table-light">
                <tr>
                    <th>رقم الهوية</th>
                    <th>الاسم</th>
                    <th>الحالة</th>
                    <th>المشروع</th> {{-- عمود جديد --}}
                </tr>
            </thead>
            <tbody>
                @foreach ($results as $row)
                    <tr>
                        <td>{{ $row['id_number'] }}</td>
                        <td>{{ $row['name'] ?? '-' }}</td>
                        <td>
                            @if ($row['status'] === 'سبق أن استفاد من مشروع')
                                <span class="text-danger">{{ $row['status'] }}</span>
                            @else
                                <span class="text-success">{{ $row['status'] }}</span>
                            @endif
                        </td>
                        <td>{{ $row['project'] ?? '-' }}</td> {{-- عرض اسم المشروع --}}
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
