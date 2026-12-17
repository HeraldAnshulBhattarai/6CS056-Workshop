
@csrf

@if(isset($course))
    @method('PUT')
@endif

<x-form-input
    name="name"
    label="Course Name"
    :value="$course->name ?? ''"
    required
/>

<x-form-textarea
    name="description"
    label="Course Description"
    :value="$course->description ?? ''"
    required
/>

<x-form-input
    name="duration"
    label="Duration (Days)"
    type="number"
    :value="$course->duration ?? ''"
    required
/>

<x-form-input
    name="fee"
    label="Course Fee"
    type="number"
    :value="$course->fee ?? ''"
    required
/>

<div class="form-group">
    <label for="difficulty">Difficulty</label>

    <select name="difficulty" id="difficulty" required>
        <option value="">Select Difficulty</option>

        <option value="Easy"
            @selected(old('difficulty', $course->difficulty ?? '') === 'Easy')>
            Easy
        </option>

        <option value="Medium"
            @selected(old('difficulty', $course->difficulty ?? '') === 'Medium')>
            Medium
        </option>

        <option value="Hard"
            @selected(old('difficulty', $course->difficulty ?? '') === 'Hard')>
            Hard
        </option>
    </select>
</div>

<div class="form-group">
    <label for="is_active">Course Status</label>

    <select name="is_active" id="is_active" required>
        <option value="1"
            @selected((string) old('is_active', isset($course) ? (int) $course->is_active : 1) === '1')>
            Active
        </option>

        <option value="0"
            @selected((string) old('is_active', isset($course) ? (int) $course->is_active : 1) === '0')>
            Inactive
        </option>
    </select>
</div>

<button type="submit" class="btn btn-primary">
    {{ isset($course) ? 'Update Course' : 'Create Course' }}
</button>
