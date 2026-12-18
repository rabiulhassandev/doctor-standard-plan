<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteTranslationRequest;
use App\Services\SiteTranslations;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class SiteTranslationController extends Controller
{
    public function edit(Request $request, SiteTranslations $translations): View
    {
        $query = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'customized' => ['nullable', 'boolean'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $search = $query['q'] ?? '';
        $customized = (bool) ($query['customized'] ?? false);
        $overrides = $translations->overrides();
        $rows = collect($translations->defaults())
            ->map(function (array $defaults, string $key) use ($overrides): array {
                $values = $overrides[$key] ?? ['en' => null, 'bn' => null];

                return [
                    'key' => $key,
                    'defaults' => $defaults,
                    'en' => $values['en'] ?? $defaults['en'],
                    'bn' => $values['bn'] ?? $defaults['bn'],
                    'customized' => $values['en'] !== null || $values['bn'] !== null,
                ];
            })
            ->filter(fn (array $row): bool => (! $customized || $row['customized'])
                && ($search === '' || mb_stripos(implode(' ', [$row['key'], $row['en'], $row['bn'], ...$row['defaults']]), $search) !== false));

        $page = $query['page'] ?? 1;
        $rows = new LengthAwarePaginator($rows->forPage($page, 20)->values(), $rows->count(), 20, $page, [
            'path' => route('admin.settings.translations.edit'),
            'query' => $request->except('page'),
        ]);

        return view('admin.translations', compact('rows', 'search', 'customized'));
    }

    public function update(SiteTranslationRequest $request, SiteTranslations $translations): RedirectResponse
    {
        $translations->save($request->validated('key'), $request->validated('values'));

        return back()->with('status', 'Website text saved.');
    }
}
