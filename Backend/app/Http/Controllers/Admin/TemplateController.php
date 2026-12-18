<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Database\Seeders\TemplateSeeder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function index(): View
    {
        if (Template::query()->count() === 0) {
            $this->seedDefaults();
        }

        $templates = Template::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Template $template): array => $this->serializeTemplate($template))
            ->values();

        return view('super-admin.templates.index', [
            'templates' => $templates,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateTemplate($request);

        $template = Template::query()->create($validated);

        return response()->json([
            'message' => 'Template created successfully.',
            'template' => $this->serializeTemplate($template),
        ], 201);
    }

    public function update(Request $request, Template $template): JsonResponse
    {
        $validated = $this->validateTemplate($request);

        $template->update($validated);

        return response()->json([
            'message' => 'Template updated successfully.',
            'template' => $this->serializeTemplate($template->fresh()),
        ]);
    }

    public function destroy(Template $template): JsonResponse|RedirectResponse
    {
        if ($template->is_system) {
            $message = 'System templates cannot be deleted.';

            if (request()->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->with('error', $message);
        }

        $template->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Template deleted successfully.']);
        }

        return redirect()->route('super-admin.templates.index')->with('status', 'Template deleted successfully.');
    }

    /**
     * @return array{name: string, category: string, html: string, width: int, height: int, thumbnail: ?string}
     */
    private function validateTemplate(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'html' => ['required', 'string'],
            'width' => ['nullable', 'integer', 'min:100', 'max:3000'],
            'height' => ['nullable', 'integer', 'min:100', 'max:3000'],
            'thumbnail' => ['nullable', 'string'],
        ]);

        $thumbnail = $validated['thumbnail'] ?? null;
        if (is_string($thumbnail) && $thumbnail !== '') {
            if (! Str::startsWith($thumbnail, 'data:image/')) {
                $thumbnail = null;
            } elseif (strlen($thumbnail) > 3 * 1024 * 1024) {
                abort(422, 'Thumbnail is too large.');
            }
        } else {
            $thumbnail = null;
        }

        $html = (string) $validated['html'];
        [$width, $height] = $this->extractDimensions($html, (int) ($validated['width'] ?? 794), (int) ($validated['height'] ?? 559));

        return [
            'name' => trim((string) $validated['name']),
            'category' => trim((string) $validated['category']),
            'html' => $html,
            'width' => $width,
            'height' => $height,
            'thumbnail' => $thumbnail,
        ];
    }

    /**
     * @return array{0: int, 1: int}
     */
    private function extractDimensions(string $html, int $fallbackWidth, int $fallbackHeight): array
    {
        $width = $fallbackWidth;
        $height = $fallbackHeight;

        if (preg_match('/width:\s*(\d+)px/i', $html, $matches)) {
            $width = max(100, min(3000, (int) $matches[1]));
        }

        if (preg_match('/height:\s*(\d+)px/i', $html, $matches)) {
            $height = max(100, min(3000, (int) $matches[1]));
        }

        return [$width, $height];
    }

    private function seedDefaults(): void
    {
        try {
            (new TemplateSeeder)->run();
        } catch (\Throwable) {
            // Table may not be migrated yet; page will show empty state.
        }
    }

    /**
     * @return array{id: int, name: string, category: string, html: string, width: int, height: int, is_system: bool, thumbnail: ?string}
     */
    private function serializeTemplate(Template $template): array
    {
        return [
            'id' => $template->id,
            'name' => $template->name,
            'category' => $template->category,
            'html' => $template->html,
            'width' => $template->width,
            'height' => $template->height,
            'is_system' => (bool) $template->is_system,
            'thumbnail' => $template->thumbnail,
        ];
    }
}
