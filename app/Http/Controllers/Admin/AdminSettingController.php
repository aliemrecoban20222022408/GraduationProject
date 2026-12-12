<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminSettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.settingindex', [
            'setting' => $this->currentSetting(),
            'statuses' => Setting::STATUSES,
        ]);
    }

    public function updateGeneral(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:75'],
            'status' => ['required', 'string', Rule::in(Setting::STATUSES)],
        ]);

        $this->currentSetting()->update($validated);

        return $this->redirectToTab('general', 'General settings updated.');
    }

    public function updateSmtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'smtpserver' => ['nullable', 'string', 'max:75'],
            'smtpemail' => ['nullable', 'email', 'max:75'],
            'smtppassword' => ['nullable', 'string', 'max:25'],
        ]);

        if (blank($validated['smtppassword'] ?? null)) {
            unset($validated['smtppassword']);
        }

        $this->currentSetting()->update($validated);

        return $this->redirectToTab('smtp', 'SMTP settings updated.');
    }

    public function updateSocial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'facebook' => ['nullable', 'url', 'max:255'],
            'twitter' => ['nullable', 'url', 'max:255'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
        ]);

        $this->currentSetting()->update($validated);

        return $this->redirectToTab('social', 'Social media settings updated.');
    }

    public function updateAboutUs(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'aboutus' => ['nullable', 'string', 'max:65000'],
        ]);

        $this->currentSetting()->update($validated);

        return $this->redirectToTab('aboutus', 'About us updated.');
    }

    public function updateContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'contact' => ['nullable', 'string', 'max:65000'],
        ]);

        $this->currentSetting()->update($validated);

        return $this->redirectToTab('contact', 'Contact page updated.');
    }

    public function updateReferences(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'references' => ['nullable', 'string', 'max:5000000'],
        ]);

        $this->currentSetting()->update($validated);

        return $this->redirectToTab('references', 'References updated.');
    }

    private function currentSetting(): Setting
    {
        return Setting::query()->first()
            ?? Setting::query()->create([
                'title' => 'Inter GSM',
            ])->refresh();
    }

    private function redirectToTab(string $tab, string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.settings.index')
            ->with('tab', $tab)
            ->with('success', $message);
    }
}
