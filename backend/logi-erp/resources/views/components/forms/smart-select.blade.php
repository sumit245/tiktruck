@props([
    'id' => null,
    'name' => null,
    'options' => [],
    'selected' => null,
    'multiple' => false,
    'placeholder' => 'Select option(s)',
    'searchPlaceholder' => 'Search...',
    'maxChips' => 4,
    'ariaLabel' => null,
    'ariaDescribedby' => null,
])

@php
    $stableKey = $name ?: 'field';
    $resolvedId = $id ?: 'tt_smart_select_'.preg_replace('/[^a-zA-Z0-9_-]/', '_', $stableKey);
    $listboxId = $resolvedId.'_listbox';
    $searchId = $resolvedId.'_search';
    $controlAriaLabel = $ariaLabel ?? $placeholder;
    $oldValue = filled($name) ? old($name, $selected) : $selected;
    $selectedValues = collect($oldValue)->flatten()->filter(fn ($value) => $value !== null && $value !== '')->map(fn ($value) => (string) $value)->values()->all();
@endphp

<div
    id="{{ $resolvedId }}"
    class="tt-ui-smart-select"
    data-multiple="{{ $multiple ? '1' : '0' }}"
    data-placeholder="{{ $placeholder }}"
    data-search-placeholder="{{ $searchPlaceholder }}"
    data-max-chips="{{ (int) $maxChips }}"
>
    <select
        name="{{ $name }}{{ $multiple ? '[]' : '' }}"
        class="tt-ui-smart-select__native"
        {{ $multiple ? 'multiple' : '' }}
        hidden
        tabindex="-1"
        aria-hidden="true"
    >
        @foreach($options as $value => $label)
            <option value="{{ $value }}" @selected(in_array((string) $value, $selectedValues, true))>{{ $label }}</option>
        @endforeach
    </select>

    <button
        type="button"
        class="tt-ui-smart-select__control"
        aria-label="{{ $controlAriaLabel }}"
    >
        <span class="tt-ui-smart-select__chips"></span>
        <span class="tt-ui-smart-select__caret" aria-hidden="true">▾</span>
    </button>

    <div id="{{ $listboxId }}" class="tt-ui-smart-select__menu" role="listbox" aria-multiselectable="{{ $multiple ? 'true' : 'false' }}" hidden>
        <input
            type="text"
            id="{{ $searchId }}"
            class="tt-ui-input tt-ui-smart-select__search"
            placeholder="{{ $searchPlaceholder }}"
            aria-label="{{ $searchPlaceholder }}"
            role="combobox"
            aria-autocomplete="list"
            aria-controls="{{ $listboxId }}"
            aria-expanded="false"
            @if(filled($ariaDescribedby))
                aria-describedby="{{ $ariaDescribedby }}"
            @endif
            autocomplete="off"
        />
        <div class="tt-ui-smart-select__list">
            @foreach($options as $value => $label)
                <button
                    type="button"
                    id="{{ $resolvedId }}_option_{{ $loop->index }}"
                    role="option"
                    class="tt-ui-smart-select__item"
                    data-value="{{ $value }}"
                    aria-selected="false"
                >
                    <span class="tt-ui-smart-select__item-check" aria-hidden="true">✓</span>
                    <span>{{ $label }}</span>
                </button>
            @endforeach
        </div>
    </div>
</div>

<script>
    (function () {
        const root = document.getElementById(@json($resolvedId));
        if (!root || root.dataset.initialized === '1') return;
        root.dataset.initialized = '1';

        const multiple = root.dataset.multiple === '1';
        const placeholder = root.dataset.placeholder || 'Select option(s)';
        const maxChips = Number(root.dataset.maxChips || 4);
        const native = root.querySelector('.tt-ui-smart-select__native');
        const control = root.querySelector('.tt-ui-smart-select__control');
        const chips = root.querySelector('.tt-ui-smart-select__chips');
        const menu = root.querySelector('.tt-ui-smart-select__menu');
        const search = root.querySelector('.tt-ui-smart-select__search');
        const items = Array.from(root.querySelectorAll('.tt-ui-smart-select__item'));
        let activeItem = null;
        let typeaheadBuffer = '';
        let typeaheadTimer = null;

        function getVisibleItems() {
            return items.filter(item => !item.hidden);
        }

        function setActiveItem(item) {
            items.forEach((entry) => {
                entry.classList.toggle('is-active-option', entry === item);
            });
            activeItem = item || null;
            if (activeItem && activeItem.id) {
                search.setAttribute('aria-activedescendant', activeItem.id);
            } else {
                search.removeAttribute('aria-activedescendant');
            }
        }

        function moveActive(delta) {
            const visibleItems = getVisibleItems();
            if (visibleItems.length === 0) {
                setActiveItem(null);
                return;
            }

            const currentIndex = activeItem ? visibleItems.indexOf(activeItem) : -1;
            let nextIndex = currentIndex + delta;

            if (nextIndex < 0) nextIndex = visibleItems.length - 1;
            if (nextIndex >= visibleItems.length) nextIndex = 0;

            const nextItem = visibleItems[nextIndex];
            setActiveItem(nextItem);
            nextItem.scrollIntoView({ block: 'nearest' });
        }

        function moveToBoundary(which) {
            const visibleItems = getVisibleItems();
            if (visibleItems.length === 0) {
                setActiveItem(null);
                return;
            }

            const target = which === 'start'
                ? visibleItems[0]
                : visibleItems[visibleItems.length - 1];

            setActiveItem(target);
            target.scrollIntoView({ block: 'nearest' });
        }

        function runTypeahead(character) {
            const normalized = (character || '').toLowerCase();
            if (!normalized) return;

            typeaheadBuffer += normalized;
            if (typeaheadTimer) clearTimeout(typeaheadTimer);
            typeaheadTimer = setTimeout(() => {
                typeaheadBuffer = '';
            }, 400);

            const visibleItems = getVisibleItems();
            if (visibleItems.length === 0) return;

            const startIndex = activeItem ? visibleItems.indexOf(activeItem) : -1;
            for (let step = 1; step <= visibleItems.length; step += 1) {
                const candidate = visibleItems[(startIndex + step) % visibleItems.length];
                const label = candidate.textContent.trim().toLowerCase();
                if (label.startsWith(typeaheadBuffer)) {
                    setActiveItem(candidate);
                    candidate.scrollIntoView({ block: 'nearest' });
                    return;
                }
            }
        }
        function closeOtherMenus() {
            document.querySelectorAll('.tt-ui-smart-select').forEach((instanceRoot) => {
                if (instanceRoot === root) return;
                const otherMenu = instanceRoot.querySelector('.tt-ui-smart-select__menu');
                const otherControl = instanceRoot.querySelector('.tt-ui-smart-select__control');
                const otherSearch = instanceRoot.querySelector('.tt-ui-smart-select__search');
                const otherItems = Array.from(instanceRoot.querySelectorAll('.tt-ui-smart-select__item'));
                if (otherMenu) {
                    otherMenu.hidden = true;
                }
                if (otherControl) {
                    otherControl.classList.remove('is-open');
                }
                if (otherSearch) {
                    otherSearch.setAttribute('aria-expanded', 'false');
                    otherSearch.removeAttribute('aria-activedescendant');
                    otherSearch.value = '';
                }
                otherItems.forEach((item) => {
                    item.hidden = false;
                });
            });
        }

        const selectedSet = new Set(
            Array.from(native.options)
                .filter(option => option.selected)
                .map(option => String(option.value))
        );

        function syncNative() {
            Array.from(native.options).forEach(option => {
                option.selected = selectedSet.has(String(option.value));
            });
            native.dispatchEvent(new Event('change', { bubbles: true }));
        }

        function renderChips() {
            const selectedOptions = Array.from(native.options).filter(option => selectedSet.has(String(option.value)));

            if (selectedOptions.length === 0) {
                chips.innerHTML = `<span class="tt-ui-smart-select__placeholder">${placeholder}</span>`;
                return;
            }

            const visible = selectedOptions.slice(0, maxChips);
            const hiddenCount = selectedOptions.length - visible.length;

            chips.innerHTML = visible.map(option => (
                `<span class="tt-ui-smart-chip">${option.text}</span>`
            )).join('') + (hiddenCount > 0 ? `<span class="tt-ui-smart-chip">+${hiddenCount}</span>` : '');
        }

        function renderSelection() {
            items.forEach(item => {
                const value = String(item.dataset.value || '');
                const active = selectedSet.has(value);
                item.classList.toggle('is-selected', active);
                item.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            renderChips();
            syncNative();
        }

        function openMenu() {
            closeOtherMenus();
            menu.hidden = false;
            control.classList.add('is-open');
            search.setAttribute('aria-expanded', 'true');
            const selectedVisible = getVisibleItems().find((item) => item.classList.contains('is-selected'));
            setActiveItem(selectedVisible || getVisibleItems()[0] || null);
            search.focus();
        }

        function closeMenu() {
            menu.hidden = true;
            control.classList.remove('is-open');
            search.setAttribute('aria-expanded', 'false');
            search.removeAttribute('aria-activedescendant');
            search.value = '';
            items.forEach(item => { item.hidden = false; });
            setActiveItem(null);
        }

        control.addEventListener('click', function (event) {
            event.stopPropagation();
            if (menu.hidden) openMenu();
            else closeMenu();
        });

        items.forEach(item => {
            item.addEventListener('click', function () {
                const value = String(item.dataset.value || '');
                if (!multiple) {
                    selectedSet.clear();
                    selectedSet.add(value);
                    renderSelection();
                    closeMenu();
                    return;
                }

                if (selectedSet.has(value)) selectedSet.delete(value);
                else selectedSet.add(value);
                renderSelection();
            });
        });

        search.addEventListener('input', function (event) {
            event.stopPropagation();
            const query = search.value.trim().toLowerCase();
            items.forEach(item => {
                const label = item.textContent.toLowerCase();
                item.hidden = query.length > 0 && !label.includes(query);
            });
            setActiveItem(getVisibleItems()[0] || null);
        });

        menu.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        search.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                if (menu.hidden) openMenu();
                moveActive(1);
                return;
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();
                if (menu.hidden) openMenu();
                moveActive(-1);
                return;
            }

            if (event.key === 'Enter' && activeItem) {
                event.preventDefault();
                activeItem.click();
                return;
            }

            if (event.key === 'Home') {
                event.preventDefault();
                if (menu.hidden) openMenu();
                moveToBoundary('start');
                return;
            }

            if (event.key === 'End') {
                event.preventDefault();
                if (menu.hidden) openMenu();
                moveToBoundary('end');
                return;
            }

            if ((event.key === 'Enter' || event.key === ' ') && menu.hidden) {
                event.preventDefault();
                openMenu();
                return;
            }

            if (event.key.length === 1 && !event.ctrlKey && !event.metaKey && !event.altKey) {
                if (menu.hidden) openMenu();
                runTypeahead(event.key);
            }
        });

        document.addEventListener('click', function (event) {
            if (!root.contains(event.target)) closeMenu();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape') return;
            if (menu.hidden) return;
            closeMenu();
            control.focus();
        });

        renderSelection();
    })();
</script>
