@extends('layouts.adminlayout')

@section('page-title', 'Setting')

@php
    $tabs = [
        'general' => 'General',
        'smtp' => 'Smtp Email',
        'social' => 'Social Media',
        'aboutus' => 'About us',
        'contact' => 'Contact Page',
        'references' => 'References',
    ];

    $contentTabs = [
        'aboutus' => 'admin.settings.aboutus',
        'contact' => 'admin.settings.contact',
        'references' => 'admin.settings.references',
    ];

    $activeTab = session('tab', old('_tab', 'general'));

    if (! array_key_exists($activeTab, $tabs)) {
        $activeTab = 'general';
    }
@endphp

@section('content')
    <h2 class="mb-4">Setting</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <ul class="nav nav-tabs mb-0" id="settingTabs" role="tablist">
        @foreach ($tabs as $key => $label)
            <li class="nav-item" role="presentation">
                <button type="button"
                        class="nav-link {{ $activeTab === $key ? 'active' : '' }}"
                        id="tab-{{ $key }}"
                        data-setting-tab="{{ $key }}"
                        role="tab"
                        aria-controls="pane-{{ $key }}"
                        aria-selected="{{ $activeTab === $key ? 'true' : 'false' }}">
                    {{ $label }}
                </button>
            </li>
        @endforeach
    </ul>

    <div class="bg-white border border-top-0 rounded-bottom p-4">
        <div class="setting-pane" id="pane-general" role="tabpanel" aria-labelledby="tab-general" @if ($activeTab !== 'general') hidden @endif>
            <form action="{{ route('admin.settings.general') }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="_tab" value="general">

                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $setting->title) }}" required>
                </div>
                <div class="mb-3">
                    <label for="keywords" class="form-label">Keywords</label>
                    <input type="text" name="keywords" id="keywords" class="form-control" value="{{ old('keywords', $setting->keywords) }}">
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <input type="text" name="description" id="description" class="form-control" value="{{ old('description', $setting->description) }}">
                </div>
                <div class="mb-3">
                    <label for="company" class="form-label">Company</label>
                    <input type="text" name="company" id="company" class="form-control" value="{{ old('company', $setting->company) }}">
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $setting->address) }}">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $setting->phone) }}">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $setting->email) }}">
                </div>
                <div class="mb-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $setting->status) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>

        <div class="setting-pane" id="pane-smtp" role="tabpanel" aria-labelledby="tab-smtp" @if ($activeTab !== 'smtp') hidden @endif>
            <form action="{{ route('admin.settings.smtp') }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="_tab" value="smtp">

                <div class="mb-3">
                    <label for="smtpserver" class="form-label">Smtp Server</label>
                    <input type="text" name="smtpserver" id="smtpserver" class="form-control" value="{{ old('smtpserver', $setting->smtpserver) }}">
                </div>
                <div class="mb-3">
                    <label for="smtpemail" class="form-label">Smtp Email</label>
                    <input type="email" name="smtpemail" id="smtpemail" class="form-control" value="{{ old('smtpemail', $setting->smtpemail) }}">
                </div>
                <div class="mb-4">
                    <label for="smtppassword" class="form-label">Smtppassword</label>
                    <input type="password" name="smtppassword" id="smtppassword" class="form-control" autocomplete="new-password" placeholder="Leave blank to keep the current password">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>

        <div class="setting-pane" id="pane-social" role="tabpanel" aria-labelledby="tab-social" @if ($activeTab !== 'social') hidden @endif>
            <form action="{{ route('admin.settings.social') }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="_tab" value="social">

                <div class="mb-3">
                    <label for="facebook" class="form-label">Facebook</label>
                    <input type="url" name="facebook" id="facebook" class="form-control" value="{{ old('facebook', $setting->facebook) }}" placeholder="https://">
                </div>
                <div class="mb-3">
                    <label for="twitter" class="form-label">Twitter</label>
                    <input type="url" name="twitter" id="twitter" class="form-control" value="{{ old('twitter', $setting->twitter) }}" placeholder="https://">
                </div>
                <div class="mb-3">
                    <label for="linkedin" class="form-label">Linkedin</label>
                    <input type="url" name="linkedin" id="linkedin" class="form-control" value="{{ old('linkedin', $setting->linkedin) }}" placeholder="https://">
                </div>
                <div class="mb-4">
                    <label for="instagram" class="form-label">Instagram</label>
                    <input type="url" name="instagram" id="instagram" class="form-control" value="{{ old('instagram', $setting->instagram) }}" placeholder="https://">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>

        @foreach ($contentTabs as $field => $route)
            <div class="setting-pane" id="pane-{{ $field }}" role="tabpanel" aria-labelledby="tab-{{ $field }}" @if ($activeTab !== $field) hidden @endif>
                <form action="{{ route($route) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="_tab" value="{{ $field }}">

                    <div class="mb-4">
                        <label for="{{ $field }}" class="form-label">{{ $tabs[$field] }}</label>
                        <textarea name="{{ $field }}" id="{{ $field }}" class="form-control summernote" rows="10">{{ old($field, $setting->{$field}) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        @endforeach
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
@endpush

@push('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
    <script>
        $(function () {
            $('.summernote').summernote({
                height: 300,
            });
        });
    </script>
    <script>
        (function () {
            const tabButtons = document.querySelectorAll('[data-setting-tab]');
            const panes = document.querySelectorAll('.setting-pane');

            tabButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    const key = button.dataset.settingTab;

                    tabButtons.forEach((other) => {
                        const isActive = other === button;
                        other.classList.toggle('active', isActive);
                        other.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    });

                    panes.forEach((pane) => {
                        pane.hidden = pane.id !== 'pane-' + key;
                    });
                });
            });
        })();
    </script>
@endpush
