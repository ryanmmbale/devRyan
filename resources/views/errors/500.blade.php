<x-errors.shell
    code="500"
    mood="panic"
    :back="false"
    :eyebrow="__('Error 500 · Server error')"
    :headline="__('Something broke.')"
    :accent="__('loudly.')"
    :illustration-label="__('A panicking developer with sparks overhead')"
>
    {{ __('It worked on my machine.') }}
</x-errors.shell>
