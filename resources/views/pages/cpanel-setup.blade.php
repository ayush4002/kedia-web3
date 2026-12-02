@extends('layouts.app')

@section('title', 'cPanel Production Setup & Diagnostics | Kedia Builders')

@section('content')
<section class="py-12 bg-paper-100 min-h-screen">
    <div class="max-w-4xl mx-auto px-6 sm:px-10 lg:px-12 space-y-6">
        
        <!-- Header -->
        <div class="bg-white p-7 rounded-2xl border border-paper-300 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Production Ready</span>
                <h1 class="text-2xl font-bold text-navy mt-1">cPanel Deployment &amp; Diagnostics</h1>
                <p class="text-sm text-slate-600 mt-1">System health, environment checks, and one-click artisan utilities for shared hosting.</p>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-semibold bg-navy text-white">
                    PHP {{ $phpVersion }}
                </span>
            </div>
        </div>

        <!-- System Checks Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Database Connection Card -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-navy">Database Status</h2>
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold {{ $dbConnected ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20' : 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/20' }}">
                        {{ $dbConnected ? 'CONNECTED' : 'DISCONNECTED' }}
                    </span>
                </div>
                @if($dbConnected)
                    <div class="text-xs space-y-1 text-slate-600">
                        <div>Database connection established successfully via PDO.</div>
                        <div class="font-semibold text-emerald-700">{{ $dbTables }} tables detected in schema.</div>
                    </div>
                @else
                    <div class="p-3 rounded-lg bg-red-50 text-red-700 text-xs break-all">
                        {{ $dbError }}
                    </div>
                    <p class="text-xs text-slate-500">Check DB_HOST (usually 'localhost' on cPanel), DB_DATABASE, DB_USERNAME, and DB_PASSWORD in your .env file.</p>
                @endif
            </div>

            <!-- Directory Permissions Card -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-lg font-bold text-navy">Storage Writable Checks</h2>
                <div class="grid grid-cols-1 gap-2 text-xs">
                    @foreach($writablePaths as $path => $status)
                        <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                            <span class="text-slate-700">{{ $path }}</span>
                            <span class="font-semibold {{ $status ? 'text-emerald-700' : 'text-red-600' }}">
                                {{ $status ? 'WRITABLE' : 'PERMISSION DENIED' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Required Extensions Card -->
            <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4 md:col-span-2">
                <h2 class="text-lg font-bold text-navy">Required PHP Extensions</h2>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 text-xs">
                    @foreach($extensionStatus as $ext => $loaded)
                        <div class="p-3 rounded-lg border flex items-center justify-between {{ $loaded ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-red-50 border-red-200 text-red-800' }}">
                            <span class="font-semibold">{{ $ext }}</span>
                            <span>{{ $loaded ? '✓' : '✗' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- One-Click cPanel Maintenance Actions -->
        <div class="bg-white p-7 rounded-xl border border-slate-200 shadow-sm space-y-5">
            <div>
                <h2 class="text-lg font-bold text-navy">One-Click Artisan Actions</h2>
                <p class="text-xs text-slate-600 mt-1">Run production maintenance tasks directly from this page without needing SSH terminal access.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                
                <!-- Run Migrations -->
                <form action="{{ route('cpanel.action') }}" method="POST">
                    @csrf
                    <input type="hidden" name="key" value="{{ request('key') }}">
                    <input type="hidden" name="action" value="migrate">
                    <button type="submit" class="w-full p-4 rounded-xl bg-navy hover:bg-navy-700 text-white text-xs font-semibold transition text-left space-y-1 shadow-sm">
                        <div class="text-brass-300 uppercase tracking-wide">Database</div>
                        <div class="text-sm">Run Migrations</div>
                        <div class="text-[11px] text-slate-300 font-normal">migrate --force</div>
                    </button>
                </form>

                <!-- Build Production Cache -->
                <form action="{{ route('cpanel.action') }}" method="POST">
                    @csrf
                    <input type="hidden" name="key" value="{{ request('key') }}">
                    <input type="hidden" name="action" value="cache">
                    <button type="submit" class="w-full p-4 rounded-xl bg-navy hover:bg-navy-700 text-white text-xs font-semibold transition text-left space-y-1 shadow-sm">
                        <div class="text-emerald-300 uppercase tracking-wide">Performance</div>
                        <div class="text-sm">Compile Caches</div>
                        <div class="text-[11px] text-slate-300 font-normal">config, route &amp; view</div>
                    </button>
                </form>

                <!-- Clear Caches -->
                <form action="{{ route('cpanel.action') }}" method="POST">
                    @csrf
                    <input type="hidden" name="key" value="{{ request('key') }}">
                    <input type="hidden" name="action" value="clear">
                    <button type="submit" class="w-full p-4 rounded-xl bg-navy hover:bg-navy-700 text-white text-xs font-semibold transition text-left space-y-1 shadow-sm">
                        <div class="text-amber-300 uppercase tracking-wide">Refresh</div>
                        <div class="text-sm">Clear All Caches</div>
                        <div class="text-[11px] text-slate-300 font-normal">optimize:clear</div>
                    </button>
                </form>

                <!-- Storage Symlink -->
                <form action="{{ route('cpanel.action') }}" method="POST">
                    @csrf
                    <input type="hidden" name="key" value="{{ request('key') }}">
                    <input type="hidden" name="action" value="storage_link">
                    <button type="submit" class="w-full p-4 rounded-xl bg-navy hover:bg-navy-700 text-white text-xs font-semibold transition text-left space-y-1 shadow-sm">
                        <div class="text-sky-300 uppercase tracking-wide">Media</div>
                        <div class="text-sm">Storage Symlink</div>
                        <div class="text-[11px] text-slate-300 font-normal">storage:link / mirror</div>
                    </button>
                </form>

            </div>
        </div>

        <!-- Quick Deployment Notes -->
        <div class="bg-navy-900 text-white p-6 sm:p-7 rounded-xl shadow-sm space-y-3">
            <h3 class="text-base font-bold text-brass-300">cPanel Quick Deployment Instructions</h3>
            <ol class="list-decimal list-inside text-xs text-slate-300 space-y-2 leading-relaxed">
                <li>Create your MySQL database and user in cPanel <strong>MySQL Databases</strong>, then assign all privileges to the user.</li>
                <li>Import <code>database/cpanel_import.sql</code> via cPanel <strong>phpMyAdmin</strong>.</li>
                <li>Copy <code>.env.cpanel.example</code> to <code>.env</code> and update your database credentials and <code>APP_URL</code>.</li>
                <li>Upload the files to your server (or deploy via cPanel Git Version Control).</li>
                <li>Visit <code>https://yourdomain.com/cpanel-setup?key=kedia2026_cpanel_setup</code> to verify diagnostics and compile caches!</li>
            </ol>
        </div>

    </div>
</section>
@endsection
