@extends('admin.layout')

@section('title', 'Website translations')
@section('intro')
    <p class="admin-muted mt-1.5 text-sm">Edit the public website’s English and Bangla labels, headings, and messages. These texts come from the language files. Clear a field to restore its default text.</p>
@endsection
@section('actions')
    <a class="admin-button" href="{{ route('admin.settings.edit') }}">Back to Settings</a>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.settings.translations.edit') }}" class="admin-surface mb-5 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-0 flex-[1_1_16rem]">
            <label class="admin-field-label mb-1.5" for="translation-search">Search website texts</label>
            <input class="admin-control" id="translation-search" name="q" type="search" value="{{ $search }}" placeholder="Search in English, Bangla or by key" maxlength="150">
        </div>
        <label class="flex min-h-11 items-center gap-2 text-sm font-medium">
            <input type="checkbox" name="customized" value="1" class="size-4 accent-teal-800" @checked($customized)> Customized only
        </label>
        <button class="admin-button admin-button-primary" type="submit"><x-public.icon name="search" /> Search</button>
        @if($search !== '' || $customized)
            <a class="admin-link self-center" href="{{ route('admin.settings.translations.edit') }}">Clear filters</a>
        @endif
    </form>

    <p class="admin-muted mb-3 text-sm">{{ $rows->total() }} matching text {{ $rows->total() === 1 ? 'entry' : 'entries' }}</p>

    <div class="grid gap-3">
        @forelse($rows as $row)
            @php($editing = old('key') === $row['key'])
            <form method="POST" action="{{ route('admin.settings.translations.update') }}" class="admin-surface p-4 sm:p-5">
                @csrf @method('PUT')
                <input type="hidden" name="key" value="{{ $row['key'] }}">

                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="break-all font-mono text-sm font-semibold">site.{{ $row['key'] }}</h2>
                    @if($row['customized'])<span class="admin-badge" data-status="active">Customized</span>@endif
                </div>
                <div class="grid items-start gap-4 lg:grid-cols-2">
                    @foreach(['en' => 'English', 'bn' => 'বাংলা'] as $locale => $label)
                        @php($fieldId = 'translation-'.$locale.'-'.str_replace('.', '-', $row['key']))
                        <div class="min-w-0">
                            <label for="{{ $fieldId }}" class="admin-field-label mb-1.5">{{ $label }}</label>
                            <textarea id="{{ $fieldId }}" class="admin-control" name="values[{{ $locale }}]" lang="{{ $locale }}" rows="3" maxlength="10000" placeholder="{{ $row['defaults'][$locale] }}" @if($editing && $errors->has('values.'.$locale)) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @endif>{{ $editing ? old('values.'.$locale) : $row[$locale] }}</textarea>
                            @if($row[$locale] !== $row['defaults'][$locale])
                                <p class="admin-muted mt-1.5 break-words text-xs"><span class="font-semibold">Original text</span> {{ $row['defaults'][$locale] }}</p>
                            @endif
                            @if($editing && $errors->has('values.'.$locale))
                                <p id="{{ $fieldId }}-error" class="mt-1.5 text-xs text-red-700">{{ $errors->first('values.'.$locale) }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="mt-3 flex justify-end">
                    <button type="submit" class="admin-button admin-button-small">Save text</button>
                </div>
            </form>
        @empty
            <div class="admin-surface p-5 text-center">
                <p class="font-semibold">No matching texts</p>
                <a class="admin-link mt-2 inline-block" href="{{ route('admin.settings.translations.edit') }}">Show all text entries</a>
            </div>
        @endforelse
    </div>
    @if($rows->hasPages())<div class="mt-5">{{ $rows->links() }}</div>@endif
@endsection
