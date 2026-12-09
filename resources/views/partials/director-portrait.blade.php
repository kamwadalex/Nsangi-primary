@php
    $photo = $school['head_teacher_photo'] ?? null;
    $name = $school['head_teacher_name'] ?? 'Director';
@endphp

<div class="head-teacher-photo">
    @if(!empty($photo))
        <x-school-image
            :src="$photo"
            variant="portrait"
            label="Director Photo"
            :alt="$name"
        />
    @else
        <x-image-placeholder variant="portrait" label="Director Photo" class="head-teacher-photo__placeholder" />
    @endif
</div>