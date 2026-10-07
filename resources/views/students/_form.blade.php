<div class="form-grid">
    <label class="form-field form-wide"><span>Full name <b>*</b></span><input name="name" value="{{ old('name', $student->name ?? '') }}" required maxlength="120" autocomplete="name" placeholder="e.g. Alex Morgan"><small>The student's first and last name.</small></label>
    <label class="form-field"><span>Email address <b>*</b></span><input type="email" name="email" value="{{ old('email', $student->email ?? '') }}" required maxlength="254" autocomplete="email" placeholder="alex@example.com"></label>
    <label class="form-field"><span>Phone number</span><input type="tel" name="phone" value="{{ old('phone', $student->phone ?? '') }}" maxlength="40" autocomplete="tel" placeholder="+1 (555) 000-0000"></label>
    <label class="form-field"><span>Date of birth</span><input type="date" name="date_of_birth" value="{{ old('date_of_birth', isset($student) && $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}" max="{{ now()->toDateString() }}"></label>
    <label class="form-field form-wide"><span>Address</span><textarea name="address" rows="3" maxlength="500" autocomplete="street-address" placeholder="Street, city, and region">{{ old('address', $student->address ?? '') }}</textarea><small>Optional. You can update this information later.</small></label>
</div>
