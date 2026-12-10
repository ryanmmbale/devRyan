{{--
    Bento grid. Children set their own `flex-[grow_shrink_basis]`, which is what
    gives the design its uneven, self-packing rows rather than a rigid column
    count. Stacks to one column on phones because the bases exceed the width.
--}}
<div {{ $attributes->class(['flex flex-wrap gap-4']) }}>
    {{ $slot }}
</div>
