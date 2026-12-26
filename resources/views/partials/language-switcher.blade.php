<form method="POST" action="{{ route('language.update') }}" class="language-switcher">
    @csrf
    <label for="locale" class="visually-hidden">{{ __('Language') }}</label>
    <select id="locale" name="locale" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="{{ __('Language') }}">
        <option value="km" @selected(app()->getLocale() === 'km')>🇰🇭 ភាសាខ្មែរ</option>
        <option value="en" @selected(app()->getLocale() === 'en')>🇬🇧 English</option>
    </select>
</form>
