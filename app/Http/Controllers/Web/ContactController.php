<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\MergeContactRequest;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Models\Contact;
use App\Models\CustomField;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(
        private readonly ContactService $contactService
    ) {
    }

    public function index(Request $request)
    {
        $contacts = $this->contactService->paginate($request->user(), $request->only(['search', 'status', 'source']));

        return view('contacts.index', [
            'contacts' => $contacts,
            'customFields' => CustomField::query()->where('organization_id', $request->user()->organization_id)->with('options')->get(),
            'filters' => $request->only(['search', 'status', 'source']),
        ]);
    }

    public function store(StoreContactRequest $request): JsonResponse
    {
        $contact = $this->contactService->create($request->user(), $request->validated(), $request->allFiles());

        return response()->json([
            'success' => true,
            'message' => 'Contact saved successfully.',
            'data' => $contact,
        ], 201);
    }

    public function update(UpdateContactRequest $request, int $contactId): JsonResponse
    {
        $contact = Contact::query()
            ->where('organization_id', $request->user()->organization_id)
            ->findOrFail($contactId);

        $contact = $this->contactService->update($contact, $request->user(), $request->validated(), $request->allFiles());

        return response()->json([
            'success' => true,
            'message' => 'Contact updated successfully.',
            'data' => $contact,
        ]);
    }

    public function destroy(Request $request, int $contactId): JsonResponse
    {
        $contact = Contact::query()
            ->where('organization_id', $request->user()->organization_id)
            ->findOrFail($contactId);

        $this->contactService->delete($contact, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Contact deleted successfully.',
        ]);
    }

    public function merge(MergeContactRequest $request): JsonResponse
    {
        $organizationId = $request->user()->organization_id;

        $primary = Contact::query()
            ->where('organization_id', $organizationId)
            ->with(['files', 'customFieldValues'])
            ->findOrFail($request->integer('primary_contact_id'));

        $secondary = Contact::query()
            ->where('organization_id', $organizationId)
            ->with(['files', 'customFieldValues'])
            ->findOrFail($request->integer('secondary_contact_id'));

        $merged = $this->contactService->merge($primary, $secondary, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Contacts merged successfully.',
            'data' => $merged,
        ]);
    }
}
