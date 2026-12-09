@extends('layouts.print-application')

@section('title', 'Admission Application — ' . $application->child_name)

@section('content')
<div class="print-form">
    <header class="print-form__header">
        <div class="print-form__logo">
            <x-school-image
                :src="$school['logo'] ?? null"
                variant="badge"
                label="School badge"
                :alt="$school['school_name'] ?? 'School badge'"
                :isPdf="!empty($isPdf)"
                :pdfEmbedImages="$pdfEmbedImages ?? true"
            />
        </div>
        <div class="print-form__heading">
            <h1>{{ $school['school_name'] ?? "Nsangi Parents' Primary School" }}</h1>
            <p>Online Admission Application</p>
            <p class="print-form__meta">Nursery to P.7 &middot; Mixed Day and Boarding</p>
            <p class="print-form__meta">Reference: APP-{{ str_pad((string) $application->id, 5, '0', STR_PAD_LEFT) }} &middot; Submitted {{ $application->created_at->format('j M Y, g:i A') }}</p>
        </div>
        <div class="print-form__photo print-form__photo--blank" aria-hidden="true">Passport photo</div>
    </header>

    <section class="print-form__section">
        <h2>1. Child&rsquo;s details</h2>
        <div class="print-form__grid print-form__grid--2">
            <x-print-form-field label="Child's full name" :value="$application->child_name" />
            <x-print-form-field label="Date of birth" :value="$application->date_of_birth->format('j F Y')" />
            <x-print-form-field label="Class applying for" :value="$application->class_applying_for" />
            <x-print-form-field label="Preferred arrangement (Day / Boarding)" :value="$application->attendance_type" />
        </div>
    </section>

    <section class="print-form__section">
        <h2>2. Previous schooling &amp; results</h2>
        <div class="print-form__grid print-form__grid--2">
            <x-print-form-field label="Former / previous school" :value="$application->former_school" />
            <x-print-form-field label="Class last completed" :value="$application->previous_class ?: '—'" />
            <x-print-form-field label="Results from the previous term" :value="$application->previous_term_results" :full="true" :multiline="true" />
        </div>
    </section>

    <section class="print-form__section">
        <h2>3. Parent or guardian details</h2>
        <div class="print-form__grid print-form__grid--2">
            <x-print-form-field label="Parent or guardian name" :value="$application->guardian_name" />
            <x-print-form-field label="Phone number" :value="$application->guardian_phone" />
            <x-print-form-field label="Email address" :value="$application->guardian_email ?: '—'" :full="true" />
        </div>
    </section>

    <section class="print-form__section">
        <h2>4. Additional information</h2>
        <x-print-form-field
            label="Notes from parent or guardian"
            :value="$application->message ?: '—'"
            :full="true"
            :multiline="true"
        />
    </section>

    <footer class="print-form__footer">
        <p>This application was submitted online. The school will contact the parent or guardian to confirm availability, requirements, and next steps.</p>
        <div class="print-form__signature">
            <span>Parent / guardian signature</span>
            <span>Date</span>
        </div>
        <div class="print-form__signature" style="margin-top: 1rem;">
            <span>Received by (school office)</span>
            <span>Date</span>
        </div>
    </footer>
</div>
@endsection