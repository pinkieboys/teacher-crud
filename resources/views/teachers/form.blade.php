<label for="full_name">Full Name</label>
<input id="full_name" name="full_name" value="{{ old('full_name', $teacher->full_name ?? '') }}">
@error('full_name') <div class="error">{{ $message }}</div> @enderror

<label for="gender">Gender</label>
<select id="gender" name="gender">
    <option value="">-- Select --</option>
    @foreach (['Male', 'Female'] as $g)
        <option value="{{ $g }}" @selected(old('gender', $teacher->gender ?? '') === $g)>{{ $g }}</option>
    @endforeach
</select>
@error('gender') <div class="error">{{ $message }}</div> @enderror

<label for="tel">Tel</label>
<input id="tel" name="tel" value="{{ old('tel', $teacher->tel ?? '') }}">
@error('tel') <div class="error">{{ $message }}</div> @enderror
