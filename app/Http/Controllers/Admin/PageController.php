<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SitePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Mews\Purifier\Facades\Purifier;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = SitePage::orderBy('slug')->get();

        return view('admin.pages.index', compact('pages'));
    }

    public function edit(SitePage $sitePage): View
    {
        return view('admin.pages.edit', ['page' => $sitePage]);
    }

    public function update(Request $request, SitePage $sitePage): RedirectResponse
    {
        $request->validate([
            'title'   => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
        ]);

        // Sanitize the HTML produced by the Quill editor before persisting.
        // HTMLPurifier strips script tags, event handlers, javascript: URIs, etc.
        // while preserving legitimate formatting (bold, lists, links, headings).
        $safeContent = $request->filled('content')
            ? Purifier::clean($request->input('content'))
            : '';

        $sitePage->update([
            'title'   => $request->input('title'),
            'content' => $safeContent,
        ]);

        return redirect()
            ->route('admin.pages.index')
            ->with('message', "'{$sitePage->title}' updated successfully.");
    }
}
