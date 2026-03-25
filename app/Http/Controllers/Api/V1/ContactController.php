<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\MergeContactRequest;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Models\Contact;
use App\Services\ContactService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(
        private readonly ContactService $contactService
    ) {
    }

    public function index(Request $request)
    {
        return ApiResponse::success(
            'Contacts fetched successfully.',
            $this->contactService->paginate($request->user(), $request->only(['search', 'status', 'source']))
        );
    }

    public function store(StoreContactRequest $request)
    {
        return ApiResponse::success(
            'Contact created successfully.',
            $this->contactService->create($request->user(), $request->validated(), $request->allFiles()),
            201
        );
    }

    public function update(UpdateContactRequest $request, int $contactId)
    {
        $contact = Contact::query()
            ->where('organization_id', $request->user()->organization_id)
            ->findOrFail($contactId);

        return ApiResponse::success(
            'Contact updated successfully.',
            $this->contactService->update($contact, $request->user(), $request->validated(), $request->allFiles())
        );
    }

    public function destroy(Request $request, int $contactId)
    {
        $contact = Contact::query()
            ->where('organization_id', $request->user()->organization_id)
            ->findOrFail($contactId);

        $this->contactService->delete($contact, $request->user());

        return ApiResponse::success('Contact deleted successfully.');
    }

    public function merge(MergeContactRequest $request)
    {
        $primary = Contact::query()
            ->where('organization_id', $request->user()->organization_id)
            ->with(['files', 'customFieldValues'])
            ->findOrFail($request->integer('primary_contact_id'));

        $secondary = Contact::query()
            ->where('organization_id', $request->user()->organization_id)
            ->with(['files', 'customFieldValues'])
            ->findOrFail($request->integer('secondary_contact_id'));

        return ApiResponse::success(
            'Contacts merged successfully.',
            $this->contactService->merge($primary, $secondary, $request->user())
        );
    }
}
