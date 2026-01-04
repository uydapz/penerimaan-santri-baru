<x-DashGlobeLayout :title="$title ?? ''">
    <x-Alert/>
    @if (auth()->user()->role == 1)
        <x-admindexdash :countReg="$countReg ?? ''" :countFixed="$countFixed ?? ''" :countNotifPay="$countNotifPay ?? ''" :persentase="$persentase ?? ''" :status="$status ?? ''"/>   
    @elseif(auth()->user()->role == 0)
        <x-cliindexdash :filename="$filename ?? ''" />
    @endif
</x-DashGlobeLayout>
