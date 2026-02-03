@extends('layouts.app')

@section('content')
<div class="container">
    <h2>إضافة مستفيدين لمشروع: {{ $project->name }}</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- نموذج البحث حسب المخيم --}}
    <form method="GET" action="{{ route('projects.addBeneficiaries', $project->id) }}" class="mb-3">
        <div class="row">
            <div class="col-md-6">
                <select name="camp_id" class="form-control">
                    <option value="">اختر المخيم للبحث</option>
                    @foreach($camps as $camp)
                        <option value="{{ $camp->id }}" {{ request('camp_id') == $camp->id ? 'selected' : '' }}>
                            {{ $camp->CAMP_NAME }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">بحث</button>
            </div>
        </div>
    </form>

    {{-- نموذج إضافة المستفيدين --}}
    <form action="{{ route('projects.addBeneficiaries', $project->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="beneficiaries" class="form-label">اختر المستفيدين</label>
            <select name="beneficiaries[]" id="beneficiaries" class="form-control" multiple>
                @foreach($beneficiaries as $beneficiary)
                    <option value="{{ $beneficiary->id }}">{{ $beneficiary->HEAD_OF_FAMILY_NAME }} - {{ $beneficiary->camp->CAMP_NAME ?? 'بدون مخيم' }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">إضافة</button>
    </form>
</div>
@endsection
