@push('extra_css')
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
@endpush

@if ($paginator->hasPages())
<ul class="page-numbers">
    @if (! $paginator->onFirstPage())
        <li>
            <a href="{{ $paginator->previousPageUrl() }}"><i class="fa fa-angle-double-left"></i></a>
        </li>
    @endif

    @for ($num = 1; $num <= $paginator->lastPage(); $num++)
        <li class="{{ $paginator->currentPage() == $num ? 'active' : '' }}">
            <a href="{{ $paginator->url($num) }}">{{ $num }}</a>
        </li>
    @endfor

    @if ($paginator->hasMorePages())
        <li>
            <a href="{{ $paginator->nextPageUrl() }}"><i class="fa fa-angle-double-right"></i></a>
        </li>
    @endif
</ul>
@endif
