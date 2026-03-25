@extends('layouts.app')

@section('title', 'OrbitCRM | Laravel CRM Portfolio')
@section('page_title', 'Modern CRM for Sales and Operations Teams')

@section('content')
    <section class="grid gap-8 lg:grid-cols-[1.15fr_0.85fr]">
        <div class="rounded-[2rem] border border-slate-800 bg-gradient-to-br from-cyan-500/20 via-slate-900 to-slate-950 p-8">
            <p class="text-sm uppercase tracking-[0.4em] text-cyan-300">Portfolio Project</p>
            <h2 class="mt-4 max-w-3xl text-5xl font-semibold leading-tight">OrbitCRM centralizes contacts, custom fields, files, merge workflows, and audit history in one clean Laravel app.</h2>
            <p class="mt-6 max-w-2xl text-slate-300">Built for GitHub portfolios and recruiter demos with service and repository layers, REST APIs, AJAX forms, dynamic metadata, and production-style UX.</p>
        </div>
        <div class="rounded-[2rem] border border-slate-800 bg-slate-900/70 p-8">
            <h3 class="text-2xl font-semibold">What makes it strong</h3>
            <ul class="mt-6 space-y-4 text-slate-300">
                <li>CRM domain with more depth than simple contact CRUD</li>
                <li>Dynamic custom fields and contact merge workflow</li>
                <li>Search, filtering, file handling, audit trail, and API support</li>
            </ul>
        </div>
    </section>
@endsection
