<div class="card-body">
    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $teamMember->name ?? '') }}"
                required>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Designation <span class="text-danger">*</span></label>
            <input type="text" name="designation" class="form-control"
                value="{{ old('designation', $teamMember->designation ?? '') }}" required>
            @error('designation')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Team Type <span class="text-danger">*</span></label>
            <select name="team_type" class="form-select" required>
                <option value="management" @selected(old('team_type', $teamMember->team_type ?? 'management') == 'management')>
                    Management Team
                </option>
                <option value="sales" @selected(old('team_type', $teamMember->team_type ?? '') == 'sales')>
                    Sales Team
                </option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" class="form-control"
                value="{{ old('sort_order', $teamMember->sort_order ?? 0) }}" min="0">
        </div>

        <div class="col-md-6">
            <label class="form-label">Office Phone</label>
            <input type="text" name="office_phone" class="form-control"
                value="{{ old('office_phone', $teamMember->office_phone ?? '') }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Mobile</label>
            <input type="text" name="mobile" class="form-control"
                value="{{ old('mobile', $teamMember->mobile ?? '') }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                value="{{ old('email', $teamMember->email ?? '') }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Profile Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">

            @if (!empty($teamMember?->image))
                <img src="{{ asset('storage/' . $teamMember->image) }}" width="100" class="mt-2 rounded">
            @endif

            @error('image')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Facebook URL</label>
            <input type="url" name="facebook" class="form-control"
                value="{{ old('facebook', $teamMember->facebook ?? '') }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">LinkedIn URL</label>
            <input type="url" name="linkedin" class="form-control"
                value="{{ old('linkedin', $teamMember->linkedin ?? '') }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Instagram URL</label>
            <input type="url" name="instagram" class="form-control"
                value="{{ old('instagram', $teamMember->instagram ?? '') }}">
        </div>

        <div class="col-md-6">
            <label class="form-label">Pinterest URL</label>
            <input type="url" name="pinterest" class="form-control"
                value="{{ old('pinterest', $teamMember->pinterest ?? '') }}">
        </div>

        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control summernote">{{ old('description', $teamMember->description ?? '') }}</textarea>
        </div>

        <div class="col-12">
            <div class="form-check">
                <input type="hidden" name="status" value="0">
                <input type="checkbox" name="status" value="1" class="form-check-input" id="status"
                    @checked(old('status', $teamMember->status ?? true))>
                <label class="form-check-label" for="status">Active</label>
            </div>
        </div>

    </div>
</div>
