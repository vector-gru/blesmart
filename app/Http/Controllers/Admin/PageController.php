<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SitePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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

        $sitePage->update($request->only('title', 'content'));

        return redirect()
            ->route('admin.pages.index')
            ->with('message', ""{$sitePage->title}" updated successfully.");
    }
}
