<li class="bg-hover py-2 px-4 d-flex align-items-center justify-content-center dropdown-item">
    @if(canAccessMenu($permission))
        <a href="{{ !empty($route) ? route($route) : 'javascript:void(0)' }}" class="">
            <div class="w-75 d-inline-block v-middle">
                <h6 class="mb-1 fw-semibold">{{ $label }}</h6>
            </div>
        </a>
    @else
        <a href="javascript:void(0)" class="disabled text-muted" style="pointer-events: none; opacity: 0.6;">
            <div class="w-75 d-inline-block v-middle">
                <h6 class="mb-1 fw-semibold">{{ $label }}</h6>
            </div>
        </a>
    @endif
</li>