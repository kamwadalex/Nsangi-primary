@extends('layouts.admin')

@section('title', 'Primary Application')

@section('content')
<div class="admin-header">
    <h1 style="margin: 0;">Primary Application</h1>
    <div class="admin-header__actions">
        <a href="{{ route('admin.admissions.primary.download', $application) }}" class="btn btn-primary">Download PDF</a>
        <a href="{{ route('admin.admissions.primary.print', $application) }}" class="btn btn-outline" target="_blank" rel="noopener noreferrer">Print / preview</a>
        <a href="{{ route('admin.admissions.primary.index') }}">Back to applications</a>
    </div>
</div>

<div class="admin-card primary-application-details">
    <p class="primary-application-details__ref">Reference APP-{{ str_pad((string) $application->id, 5, '0', STR_PAD_LEFT) }}</p>

    <h2 class="primary-application-details__section">1. Child&rsquo;s details</h2>
    <dl class="primary-application-details__grid">
        <dt>Child</dt><dd>{{ $application->child_name }}</dd>
        <dt>Date of birth</dt><dd>{{ $application->date_of_birth->format('F j, Y') }}</dd>
        <dt>Class applying for</dt><dd>{{ $application->class_applying_for }}</dd>
        <dt>Preferred arrangement</dt><dd>{{ $application->attendance_type }}</dd>
    </dl>

    <h2 class="primary-application-details__section">2. Previous schooling &amp; results</h2>
    <dl class="primary-application-details__grid">
        <dt>Former school</dt><dd>{{ $application->former_school ?: '—' }}</dd>
        <dt>Class last completed</dt><dd>{{ $application->previous_class ?: '—' }}</dd>
        <dt>Previous term results</dt><dd class="primary-application-details__pre">{{ $application->previous_term_results ?: '—' }}</dd>
    </dl>

    <h2 class="primary-application-details__section">3. Parent or guardian</h2>
    <dl class="primary-application-details__grid">
        <dt>Name</dt><dd>{{ $application->guardian_name }}</dd>
        <dt>Phone</dt><dd>{{ $application->guardian_phone }}</dd>
        <dt>Email</dt><dd>{{ $application->guardian_email ?: '—' }}</dd>
    </dl>

    <h2 class="primary-application-details__section">4. Additional information</h2>
    <dl class="primary-application-details__grid">
        <dt>Notes</dt><dd class="primary-application-details__pre">{{ $application->message ?: '—' }}</dd>
        <dt>Submitted</dt><dd>{{ $application->created_at->format('F j, Y g:i A') }}</dd>
    </dl>
</div>
@endsection