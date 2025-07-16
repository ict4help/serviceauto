<form action="{{ route('language.switch') }}" method="POST"  class="inline no-change-detection"> <!-- We use no-change-detection class for the Java in Setting page because the Java detect when something change in Setting and when the language is changed give error "no change detected" -->
    @csrf
    <button type="submit" name="language" value="en" class="btn" title="English">
        <span class="fi fi-us fis"></span>
    </button>
    <button type="submit" name="language" value="ro" class="btn" title="Romanian">
        <span class="fi fi-ro fis"></span>
    </button>
</form>