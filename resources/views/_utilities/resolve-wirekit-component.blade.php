@component($viewPath, $componentData)
    @foreach($slots as $name => $slot)
        @slot($name)
            {{ $slot }}
        @endslot
    @endforeach

    {{ $content }}
@endcomponent
