@extends('layouts.admin')

@section('title', 'Sales Submitted Form')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.reports') }}">Sales</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.reports.user', $form->seller_id) }}">Sales Information</a>
                </li>
                <li class="breadcrumb-item active">Sales Submitted Form</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-user me-2"></i>
            User details:
        </h5>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-file-alt me-2"></i>
            Sales Submitted Forms Information:
        </h5>
    </div>

    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-12">
                <strong>School Name :</strong> {{ $form->school_name }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Visit No. :</strong> {{ $form->visit_no }}
            </div>
            <div class="col-md-4">
                <strong>Visited Area. :</strong> {{ $form->visited_area }}
            </div>
            <div class="col-md-4">
                <strong>Visit Count. :</strong> {{ $form->visit_count }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <strong>School Address :</strong>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>School Email :</strong> {{ $form->sch_email }}
            </div>
            <div class="col-md-4">
                <strong>School Phone :</strong> {{ $form->sch_phone }}
            </div>
            <div class="col-md-4">
                <strong>School Mobile :</strong> {{ $form->sch_mobile }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>City :</strong> {{ $form->city }}
            </div>
            <div class="col-md-4">
                <strong>District :</strong> {{ $form->district }}
            </div>
            <div class="col-md-4">
                <strong>State :</strong> {{ $form->state }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>SCH STG :</strong> {{ $form->sch_stg }}
            </div>
            <div class="col-md-4">
                <strong>SCH upto :</strong> {{ $form->sch_upto }}
            </div>
            <div class="col-md-4">
                <strong>School Category :</strong> {{ $form->sch_category }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Concern Person :</strong>
            </div>
            <div class="col-md-4">
                <strong>Name :</strong>
            </div>
            <div class="col-md-4">
                <strong>Mobile :</strong>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Purchase :</strong> {{ $form->purchase }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-12">
                <strong>Purpose of Visit :</strong> {{ $form->visit_purpose }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <strong>Board :</strong> {{ $form->bose }}
            </div>
            <div class="col-md-4">
                <strong>Remarks :</strong> {{ $form->remarks }}
            </div>
            <div class="col-md-4">
                <strong>Visit Date :</strong> {{ \Carbon\Carbon::parse($form->visit_date)->format('d-m-Y H:i:s') }}
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <a href="{{ route('admin.reports.user', $form->seller_id) }}" class="btn btn-info">
                    Check Another Form
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
