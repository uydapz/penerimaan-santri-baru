<x-DashGlobeLayout :title="$title ?? ''">
    <x-CheckValidate/>
    @if (auth()->user()->role == 1)
        <x-admpaydash :reg="$reg ?? ''" :title="$title ?? ''" />
    @elseif(auth()->user()->role == 0)
        <x-clipaydash/>
    @endif
</x-DashGlobeLayout>
