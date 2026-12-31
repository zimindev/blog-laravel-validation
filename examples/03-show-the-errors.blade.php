<input name="title" value="{{ old('title') }}">
@error('title')
  <p class="error">{{ $message }}</p>
@enderror
