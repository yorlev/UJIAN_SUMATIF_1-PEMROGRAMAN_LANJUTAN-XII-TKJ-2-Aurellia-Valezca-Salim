@props(['backgroundcolor'])

<button class="buton" style="background-color: {{ $backgroundcolor }};">
    {{ $slot }}
</button>