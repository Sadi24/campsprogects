@extends('layouts.app')
@section('content')
    <div class="container">
        <h3>المستخدمين</h3>
        <div class="card shadow">
            <div class="card-header text-center bg-primary text-white">
                <h3>قائمة المستخدمين</h3>
            </div>
                        <div class="card-body table-responsive">
                <table class="table table-bordered table-hover text-center">
                    <thead class="table-light">
                        <tr>
                            <th>اسم المستحدم</th>
                            <th>الايميل</th>
                            <th>الصلاحية</th>

                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr id="user-row-{{ $user->id }}" >
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">لا بوجد مستخدمين </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="card-footer d-flex justify-content-center">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
