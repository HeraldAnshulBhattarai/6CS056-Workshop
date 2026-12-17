
@csrf

@if(isset($student))
    @method('PUT')
@endif

<x-form-input
    name="name"
    label="Student Name"
    :value="$student->name ?? ''"
    required
/>

<x-form-input
    name="email"
    label="Email Address"
    type="email"
    :value="$student->email ?? ''"
    required
/>

<x-form-input
    name="phone"
    label="Phone Number"
    :value="$student->phone ?? ''"
    required
/>

<x-form-textarea
    name="address"
    label="Address"
    :value="$student->address ?? ''"
/>

<x-form-input
    name="date_of_birth"
    label="Date of Birth"
    type="date"
    :value="isset($student) && $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : ''"
/>

<button type="submit" class="btn btn-primary">
    {{ isset($student) ? 'Update Student' : 'Create Student' }}
</button>
