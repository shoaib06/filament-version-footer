@php
    $id = 'fvf-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(8));
@endphp

<style>
    .fvf { display: flex; align-items: center; justify-content: flex-end; gap: .5rem; padding: 1rem 1.5rem; font-size: .75rem; line-height: 1rem; }
    .fvf--floating { position: fixed; bottom: 1rem; inset-inline-end: 1rem; z-index: 30; padding: 0; }
    .fvf [x-cloak] { display: none !important; }
    .fvf-pills { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: .375rem; margin: 0; padding: 0; list-style: none; }
    .fvf-pill { display: inline-flex; align-items: center; gap: .375rem; padding: .1875rem .625rem; border: 1px solid var(--gray-200, #e5e7eb); border-radius: 9999px; background: #fff; color: var(--gray-500, #6b7280); box-shadow: 0 1px 2px 0 rgb(0 0 0 / .04); white-space: nowrap; }
    .fvf-dot { width: .375rem; height: .375rem; flex: none; border-radius: 9999px; background: var(--primary-500, #f59e0b); }
    .fvf-ver { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, "Liberation Mono", monospace; font-size: inherit; color: var(--gray-900, #111827); }
    .fvf-update { color: var(--warning-600, #d97706); font-weight: 500; }
    .fvf-toggle { display: inline-grid; place-items: center; flex: none; width: 1.75rem; height: 1.75rem; padding: 0; border: 1px solid var(--gray-200, #e5e7eb); border-radius: 9999px; background: #fff; color: var(--gray-400, #9ca3af); box-shadow: 0 1px 2px 0 rgb(0 0 0 / .04); cursor: pointer; transition: color .15s, border-color .15s, background-color .15s; }
    .fvf-toggle:hover, .fvf-toggle[aria-expanded="true"] { color: var(--primary-600, #d97706); border-color: var(--primary-300, #fcd34d); }
    .fvf-toggle:focus-visible { outline: 2px solid var(--primary-500, #f59e0b); outline-offset: 2px; }
    .fvf-toggle svg { width: 1rem; height: 1rem; }
    .fvf-sr { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
    .dark .fvf-pill { background: var(--gray-900, #111827); border-color: rgb(255 255 255 / .1); color: var(--gray-400, #9ca3af); box-shadow: none; }
    .dark .fvf-ver { color: var(--gray-100, #f3f4f6); }
    .dark .fvf-update { color: var(--warning-400, #fbbf24); }
    .dark .fvf-toggle { background: var(--gray-900, #111827); border-color: rgb(255 255 255 / .1); color: var(--gray-500, #6b7280); box-shadow: none; }
    .dark .fvf-toggle:hover, .dark .fvf-toggle[aria-expanded="true"] { color: var(--primary-400, #fbbf24); border-color: var(--primary-500, #f59e0b); }
    @media (prefers-reduced-motion: reduce) { .fvf-toggle { transition: none; } }
</style>

<div class="fvf{{ $floating ? ' fvf--floating' : '' }}" @if ($collapsed) x-data="{ open: false }" @endif>
    <ul
        id="{{ $id }}"
        class="fvf-pills"
        aria-label="Version information"
        @if ($collapsed) x-show="open" x-cloak x-transition.opacity @endif
    >
        @foreach ($versions as $label => $version)
            <li class="fvf-pill">
                <span class="fvf-dot" aria-hidden="true"></span>
                <span>{{ $label }}</span>
                <code class="fvf-ver">{{ $version }}</code>
                @isset($updates[$label])
                    <span class="fvf-update">{{ $updates[$label] }} available</span>
                @endisset
            </li>
        @endforeach
    </ul>

    @if ($collapsed)
        <button
            type="button"
            class="fvf-toggle"
            aria-controls="{{ $id }}"
            aria-expanded="false"
            x-bind:aria-expanded="open.toString()"
            x-on:click="open = ! open"
            title="Version information"
        >
            <span class="fvf-sr">Version information</span>
            <svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd" />
            </svg>
        </button>
    @endif
</div>
