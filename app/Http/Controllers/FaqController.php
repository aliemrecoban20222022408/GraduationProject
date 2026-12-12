<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::query()->latest()->get();

        return view('admin.faqs.faqlist', [
            'faqs' => $faqs,
        ]);
    }

    public function create(): View
    {
        return view('admin.faqs.faqcreate', [
            'statuses' => Faq::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:5000'],
            'status' => ['required', 'string', Rule::in(Faq::STATUSES)],
        ]);

        Faq::query()->create($validated);

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'FAQ created.');
    }

    public function show(Faq $faq): View
    {
        return view('admin.faqs.faqshow', [
            'faq' => $faq,
        ]);
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.faqedit', [
            'faq' => $faq,
            'statuses' => Faq::STATUSES,
        ]);
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:5000'],
            'status' => ['required', 'string', Rule::in(Faq::STATUSES)],
        ]);

        $faq->update($validated);

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'FAQ updated.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'FAQ deleted.');
    }

    public function page(): View
    {
        $faqs = Faq::query()->latest()->get();

        return view('home.faq', [
            'faqs' => $faqs,
        ]);
    }
}
