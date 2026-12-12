@use('Softtan\BladeEssentials\Support\I18n')
@if($as === 'badge')
    <span class="d-inline-flex gap-1 align-items-center">
        <x-misc.badge color="secondary" soft :icon="$parsed['os_icon']" :title="I18n::get('components.user_agent.os_short', ['name' => $parsed['os']])">
            {{ $parsed['os'] }}
        </x-misc.badge>
        <x-misc.badge color="primary" soft :icon="$parsed['browser_icon']" :title="I18n::get('components.user_agent.browser_short', ['name' => $parsed['browser']])">
            {{ $parsed['browser'] }}
        </x-misc.badge>
    </span>
@else
    <span {{ $attributes->class(['d-inline-flex align-items-center flex-wrap gap-1']) }} title="{{ $parsed['full'] }}">
        @if($showIcons)
            <x-misc.icone :icon="$parsed['os_icon']" class="text-secondary" :title="I18n::get('components.user_agent.os_short', ['name' => $parsed['os']])" />
            <x-misc.icone :icon="$parsed['browser_icon']" class="text-secondary me-1" :title="I18n::get('components.user_agent.browser_short', ['name' => $parsed['browser']])" />
        @endif
        @if($showText)
            <span class="text-break">{{ $parsed['full'] }}</span>
        @endif
    </span>
@endif
