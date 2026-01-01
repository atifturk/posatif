@props(['icon' => '', 'label' => '', 'route' => '#', 'active' => false])

@php
    $isActive = false;
    try {
        $isActive = ($active === true || $active === 'true' || request()->routeIs($route));
    } catch (\Throwable $e) {
        $isActive = ($active === true || $active === 'true');
    }

    if (\Illuminate\Support\Facades\Route::has($route)) {
        $url = route($route);
    } else {
        $url = $route;
    }
@endphp

<a href="{{ $url }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-300 hover:bg-gray-200 sidebar-link {{ $isActive ? 'sidebar-link-active' : '' }}">
    @if($icon)
        <i class="fas {{ $icon }} w-5"></i>
    @endif
    <span class="text-sm">{{ $label }}</span>
</a>