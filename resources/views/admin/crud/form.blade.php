@extends('layouts.app', ['title' => $title])

@section('content')
<form class="admin-card max-w-4xl" method="post" action="{{ $model->exists ? route($route.'.update', $model) : route($route.'.store') }}">
    @csrf
    @if($model->exists)
        @method('put')
    @endif

    <div class="mb-6 border-b border-slate-200 pb-5">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-blue-600">{{ $model->exists ? 'Edit Data' : 'Tambah Data' }}</p>
        <h2 class="mt-2 text-2xl font-bold text-slate-950">{{ $title }}</h2>
        <p class="mt-1 text-sm leading-relaxed text-slate-500">Lengkapi form di bawah ini dengan data yang sesuai.</p>
    </div>

    <div class="admin-form-grid">
        @foreach($fields as $field)
            <div class="form-row {{ $field['type'] === 'textarea' ? 'sm:col-span-2' : '' }}">
                <label>{{ $field['label'] }}</label>

                @if($field['type'] === 'select' && !empty($field['searchable']))
                    @php
                        $selectedValue = old($field['name'], $model->{$field['name']});
                        $selectedLabel = filled($selectedValue) ? ($field['options'][$selectedValue] ?? '') : '';
                        $searchOptions = collect($field['options'])->map(function ($label, $value) {
                            return [
                                'value' => (string) $value,
                                'label' => (string) $label,
                            ];
                        })->values();
                    @endphp

                    <div class="relative" data-searchable-select>
                        <input class="input min-h-11 pr-10" data-searchable-input value="{{ $selectedLabel }}" placeholder="{{ $field['placeholder'] ?? 'Ketik untuk mencari' }}" autocomplete="off">
                        <input data-searchable-value type="hidden" name="{{ $field['name'] }}" value="{{ $selectedValue }}">
                        <button class="absolute inset-y-0 right-2 {{ filled($selectedValue) ? 'flex' : 'hidden' }} items-center px-2 text-sm font-bold text-slate-400 hover:text-slate-700" data-searchable-clear type="button">x</button>
                        <div class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-72 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl shadow-slate-950/15" data-searchable-results></div>
                        <script type="application/json" data-searchable-options>@json($searchOptions)</script>
                    </div>
                @elseif($field['type'] === 'select')
                    <select name="{{ $field['name'] }}">
                        @foreach($field['options'] as $value => $label)
                            <option value="{{ $value }}" @selected(old($field['name'], $model->{$field['name']}) == $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                @elseif($field['type'] === 'textarea')
                    <textarea name="{{ $field['name'] }}" rows="4">{{ old($field['name'], $model->{$field['name']}) }}</textarea>
                @elseif($field['type'] === 'checkbox')
                    <label class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm font-semibold text-slate-700">
                        <input class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-100" type="checkbox" name="{{ $field['name'] }}" value="1" @checked(old($field['name'], $model->{$field['name']} ?? true))>
                        Ya
                    </label>
                @elseif($field['type'] === 'readonly')
                    <div class="min-h-11 rounded-lg border border-slate-200 bg-slate-100 px-3 py-2.5 text-base text-slate-600">
                        {{ $field['value'] ?? '-' }}
                    </div>
                @else
                    @php
                        $fieldValue = old($field['name'], $field['type'] === 'password' ? '' : $model->{$field['name']});

                        if ($field['type'] === 'date' && $fieldValue instanceof \Illuminate\Support\Carbon) {
                            $fieldValue = $fieldValue->format('Y-m-d');
                        }
                    @endphp
                    <input
                        class="input"
                        type="{{ $field['type'] }}"
                        name="{{ $field['name'] }}"
                        value="{{ $fieldValue }}"
                        @if($route === 'admin.users' && $field['name'] === 'name') data-auto-email-name @endif
                        @if($route === 'admin.users' && !empty($field['auto_email'])) data-auto-email-target data-auto-email-domain="sman1mranggen.sch.id" @endif
                    >
                @endif

                @if(!empty($field['hint']))
                    <div class="muted mt-2">{{ $field['hint'] }}</div>
                @endif
            </div>
        @endforeach
    </div>

    <div class="actions mt-6 border-t border-slate-200 pt-5">
        <button class="btn" type="submit">Simpan</button>
        <a class="btn secondary" href="{{ route($route.'.index') }}">Kembali</a>
    </div>
</form>

<script>
document.querySelectorAll('[data-searchable-select]').forEach((selectBox) => {
    const input = selectBox.querySelector('[data-searchable-input]');
    const hidden = selectBox.querySelector('[data-searchable-value]');
    const clear = selectBox.querySelector('[data-searchable-clear]');
    const results = selectBox.querySelector('[data-searchable-results]');
    const options = JSON.parse(selectBox.querySelector('[data-searchable-options]').textContent);

    function normalize(value) {
        return value.toLowerCase().replace(/\s+/g, ' ').trim();
    }

    function searchableWords(value) {
        return normalize(value).split(/[\s._@-]+/).filter(Boolean);
    }

    function startsWithKeyword(option, keyword) {
        return searchableWords(option.label).some((word) => word.startsWith(keyword));
    }

    function includesKeyword(option, keyword) {
        return normalize(option.label).includes(keyword);
    }

    function setClearState() {
        clear.classList.toggle('hidden', input.value.length === 0);
        clear.classList.toggle('flex', input.value.length > 0);
    }

    function selectOption(option) {
        input.value = option.label;
        hidden.value = option.value;
        results.classList.add('hidden');
        setClearState();
    }

    function clearSelection() {
        input.value = '';
        hidden.value = '';
        results.classList.add('hidden');
        setClearState();
        input.focus();
    }

    function appendHighlightedText(parent, label, keyword) {
        const normalizedLabel = label.toLowerCase();
        const normalizedKeyword = keyword.toLowerCase();
        const index = normalizedLabel.indexOf(normalizedKeyword);

        if (index === -1) {
            parent.textContent = label;
            return;
        }

        if (index > 0) {
            parent.appendChild(document.createTextNode(label.slice(0, index)));
        }

        const mark = document.createElement('span');
        mark.className = 'rounded bg-blue-100 px-0.5 font-bold text-blue-700';
        mark.textContent = label.slice(index, index + keyword.length);
        parent.appendChild(mark);

        if (index + keyword.length < label.length) {
            parent.appendChild(document.createTextNode(label.slice(index + keyword.length)));
        }
    }

    function renderResults() {
        const keyword = normalize(input.value);
        results.innerHTML = '';
        hidden.value = '';
        setClearState();

        if (!keyword) {
            results.classList.add('hidden');
            return;
        }

        const primaryMatches = options.filter((option) => startsWithKeyword(option, keyword));
        const fallbackMatches = options.filter((option) => !startsWithKeyword(option, keyword) && includesKeyword(option, keyword));
        const matches = (primaryMatches.length ? primaryMatches : fallbackMatches).slice(0, 12);

        if (!matches.length) {
            const empty = document.createElement('div');
            empty.className = 'px-3 py-2 text-sm text-slate-500';
            empty.textContent = 'Data tidak ditemukan';
            results.appendChild(empty);
            results.classList.remove('hidden');
            return;
        }

        matches.forEach((option) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700';
            appendHighlightedText(button, option.label, keyword);
            button.addEventListener('mousedown', (event) => {
                event.preventDefault();
                selectOption(option);
            });
            results.appendChild(button);
        });

        results.classList.remove('hidden');
    }

    input.addEventListener('input', renderResults);
    input.addEventListener('focus', renderResults);
    input.addEventListener('blur', () => {
        setTimeout(() => results.classList.add('hidden'), 120);
    });
    clear.addEventListener('click', clearSelection);
});

const autoEmailName = document.querySelector('[data-auto-email-name]');
const autoEmailTarget = document.querySelector('[data-auto-email-target]');

if (autoEmailName && autoEmailTarget) {
    let emailEditedManually = autoEmailTarget.value.length > 0;

    function makeEmailSlug(value) {
        return value
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '.')
            .replace(/^\.+|\.+$/g, '');
    }

    function fillEmailFromName() {
        if (emailEditedManually && autoEmailTarget.dataset.generated !== 'true') {
            return;
        }

        const slug = makeEmailSlug(autoEmailName.value);
        const domain = autoEmailTarget.dataset.autoEmailDomain || 'sman1mranggen.sch.id';

        if (!slug) {
            autoEmailTarget.value = '';
            autoEmailTarget.dataset.generated = 'true';
            return;
        }

        autoEmailTarget.value = `${slug}@${domain}`;
        autoEmailTarget.dataset.generated = 'true';
    }

    autoEmailName.addEventListener('input', fillEmailFromName);
    autoEmailTarget.addEventListener('input', () => {
        emailEditedManually = true;
        autoEmailTarget.dataset.generated = 'false';
    });

    if (!autoEmailTarget.value && autoEmailName.value) {
        emailEditedManually = false;
        fillEmailFromName();
    }
}
</script>
@endsection
