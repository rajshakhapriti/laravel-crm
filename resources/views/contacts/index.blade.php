@extends('layouts.app')

@section('title', 'Contacts | OrbitCRM')
@section('page_title', 'Contact Intelligence Workspace')

@section('content')
    <section class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="space-y-6">
            <div class="grid gap-4 md:grid-cols-3">
                <article class="rounded-3xl border border-slate-800 bg-slate-900/70 p-5">
                    <p class="text-sm text-slate-400">Total Contacts</p>
                    <p class="mt-3 text-4xl font-semibold">{{ $contacts->total() }}</p>
                </article>
                <article class="rounded-3xl border border-slate-800 bg-slate-900/70 p-5">
                    <p class="text-sm text-slate-400">Qualified Leads</p>
                    <p class="mt-3 text-4xl font-semibold">{{ $contacts->where('status', 'qualified')->count() }}</p>
                </article>
                <article class="rounded-3xl border border-slate-800 bg-slate-900/70 p-5">
                    <p class="text-sm text-slate-400">Customers</p>
                    <p class="mt-3 text-4xl font-semibold">{{ $contacts->where('status', 'customer')->count() }}</p>
                </article>
            </div>

            <div class="rounded-3xl border border-slate-800 bg-slate-900/70 p-6">
                <form method="GET" class="grid gap-4 md:grid-cols-4">
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search name, email, company" class="rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                    <select name="status" class="rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                        <option value="">All statuses</option>
                        <option value="lead" @selected(($filters['status'] ?? '') === 'lead')>Lead</option>
                        <option value="qualified" @selected(($filters['status'] ?? '') === 'qualified')>Qualified</option>
                        <option value="customer" @selected(($filters['status'] ?? '') === 'customer')>Customer</option>
                    </select>
                    <select name="source" class="rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                        <option value="">All sources</option>
                        <option value="website" @selected(($filters['source'] ?? '') === 'website')>Website</option>
                        <option value="referral" @selected(($filters['source'] ?? '') === 'referral')>Referral</option>
                        <option value="linkedin" @selected(($filters['source'] ?? '') === 'linkedin')>LinkedIn</option>
                    </select>
                    <button type="submit" class="rounded-full bg-cyan-400 px-5 py-3 font-medium text-slate-950">Apply Filters</button>
                </form>
            </div>

            <div class="rounded-3xl border border-slate-800 bg-slate-900/70 p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-xl font-semibold">Contact Directory</h2>
                    <p class="text-sm text-slate-400">Merged records are hidden from the main list.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="text-slate-400">
                            <tr>
                                <th class="pb-3">Name</th>
                                <th class="pb-3">Company</th>
                                <th class="pb-3">Source</th>
                                <th class="pb-3">Status</th>
                                <th class="pb-3">Email</th>
                                <th class="pb-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($contacts as $contact)
                                <tr class="border-t border-slate-800">
                                    <td class="py-4">{{ $contact->first_name }} {{ $contact->last_name }}</td>
                                    <td class="py-4">{{ $contact->company }}</td>
                                    <td class="py-4">{{ ucfirst($contact->source) }}</td>
                                    <td class="py-4">{{ ucfirst($contact->status) }}</td>
                                    <td class="py-4">{{ $contact->email }}</td>
                                    <td class="py-4">
                                        <button type="button" class="delete-contact-button rounded-full border border-rose-500/50 px-3 py-1 text-xs text-rose-200" data-url="{{ route('contacts.destroy', $contact) }}">Delete</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400">No contacts available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <section class="rounded-3xl border border-slate-800 bg-slate-900/70 p-6">
                <h2 class="text-xl font-semibold">Add Contact</h2>
                <form id="contact-form" action="{{ route('contacts.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4" novalidate>
                    @csrf
                    <input type="text" name="first_name" placeholder="First name" required class="w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                    <p class="text-sm text-rose-400" data-error-for="first_name"></p>
                    <input type="text" name="last_name" placeholder="Last name" required class="w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                    <p class="text-sm text-rose-400" data-error-for="last_name"></p>
                    <input type="email" name="email" placeholder="Work email" required class="w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                    <p class="text-sm text-rose-400" data-error-for="email"></p>
                    <input type="text" name="phone" placeholder="Phone" class="w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                    <input type="text" name="company" placeholder="Company" class="w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                    <input type="text" name="job_title" placeholder="Job title" class="w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                    <div class="grid grid-cols-2 gap-4">
                        <select name="source" required class="rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                            <option value="">Source</option>
                            <option value="website">Website</option>
                            <option value="referral">Referral</option>
                            <option value="linkedin">LinkedIn</option>
                        </select>
                        <select name="status" required class="rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                            <option value="">Status</option>
                            <option value="lead">Lead</option>
                            <option value="qualified">Qualified</option>
                            <option value="customer">Customer</option>
                        </select>
                    </div>
                    <textarea name="notes" rows="4" placeholder="Notes" class="w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3"></textarea>
                    <input type="file" name="profile_photo" accept="image/*" class="w-full rounded-2xl border border-dashed border-slate-700 bg-slate-950 px-4 py-3">
                    <input type="file" name="document" accept=".pdf,.doc,.docx" class="w-full rounded-2xl border border-dashed border-slate-700 bg-slate-950 px-4 py-3">

                    @foreach ($customFields as $field)
                        <div>
                            <label class="mb-2 block text-sm text-slate-300">{{ $field->name }}</label>
                            @if ($field->type === 'select')
                                <select name="custom_fields[{{ $field->id }}]" class="w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                                    <option value="">Choose an option</option>
                                    @foreach ($field->options as $option)
                                        <option value="{{ $option->value }}">{{ $option->label }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input type="{{ $field->type === 'date' ? 'date' : 'text' }}" name="custom_fields[{{ $field->id }}]" class="w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                            @endif
                        </div>
                    @endforeach

                    <p id="contact-form-status" class="text-sm text-slate-400"></p>
                    <button type="submit" class="rounded-full bg-cyan-400 px-5 py-3 font-medium text-slate-950">Save Contact</button>
                </form>
            </section>

            <section class="rounded-3xl border border-slate-800 bg-slate-900/70 p-6">
                <h2 class="text-xl font-semibold">Merge Contacts</h2>
                <form id="merge-form" action="{{ route('contacts.merge') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <input type="number" name="primary_contact_id" placeholder="Primary contact ID" required class="w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                    <input type="number" name="secondary_contact_id" placeholder="Duplicate contact ID" required class="w-full rounded-2xl border border-slate-700 bg-slate-950 px-4 py-3">
                    <p id="merge-form-status" class="text-sm text-slate-400"></p>
                    <button type="submit" class="rounded-full border border-slate-600 px-5 py-3 font-medium text-white">Merge Records</button>
                </form>
            </section>
        </div>
    </section>
@endsection
