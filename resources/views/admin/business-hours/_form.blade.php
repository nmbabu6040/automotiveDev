@csrf

<div class="form-group">
    <label>Department Name <span class="text-danger">*</span></label>

    <input type="text" name="department" class="form-control"
        value="{{ old('department', $businessHour->department ?? '') }}" placeholder="e.g. Sales Departments" required>

    @error('department')
        <small class="text-danger">{{ $message }}</small>
    @enderror

    <small class="text-muted">
        Use the same department name for all days belonging to that department.
    </small>
</div>

<div class="form-group">
    <label>Day <span class="text-danger">*</span></label>

    <select name="day" class="form-control" required>
        <option value="">Select Day</option>

        @foreach (['SAT', 'SUN', 'MON', 'TUE', 'WED', 'THU', 'FRY'] as $day)
            <option value="{{ $day }}" {{ old('day', $businessHour->day ?? '') == $day ? 'selected' : '' }}>
                {{ $day }}
            </option>
        @endforeach
    </select>

    @error('day')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Opening Time</label>

            <input type="text" name="opening_time"
                value="{{ old('opening_time', $businessHour->opening_time ?? '') }}" class="form-control"
                placeholder="09:00 AM">

            @error('opening_time')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Closing Time</label>

            <input type="text" name="closing_time"
                value="{{ old('closing_time', $businessHour->closing_time ?? '') }}" class="form-control"
                placeholder="06:00 PM">

            @error('closing_time')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>

<div class="form-group">
    <label>Sort Order</label>

    <input type="number" name="sort_order" min="0"
        value="{{ old('sort_order', $businessHour->sort_order ?? 0) }}" class="form-control">
</div>

<div class="form-group">
    <div class="custom-control custom-checkbox">
        <input type="checkbox" name="is_closed" value="1" class="custom-control-input" id="is_closed"
            {{ old('is_closed', $businessHour->is_closed ?? false) ? 'checked' : '' }}>

        <label class="custom-control-label" for="is_closed">
            Closed This Day
        </label>
    </div>
</div>

<div class="form-group">
    <div class="custom-control custom-checkbox">
        <input type="checkbox" name="status" value="1" class="custom-control-input" id="status"
            {{ old('status', $businessHour->status ?? true) ? 'checked' : '' }}>

        <label class="custom-control-label text-success" for="status">
            Active
        </label>
    </div>
</div>

<button type="submit" class="btn btn-primary">
    {{ isset($businessHour) ? 'Update' : 'Save' }}
</button>

<a href="{{ route('business-hours.index') }}" class="btn btn-secondary">
    Cancel
</a>
