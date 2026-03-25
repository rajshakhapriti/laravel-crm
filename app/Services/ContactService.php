<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Contact;
use App\Models\ContactCustomFieldValue;
use App\Models\ContactFile;
use App\Models\CustomField;
use App\Models\User;
use App\Repositories\Contracts\ContactRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ContactService
{
    public function __construct(
        private readonly ContactRepositoryInterface $contacts
    ) {
    }

    public function paginate(User $user, array $filters = [])
    {
        return $this->contacts->paginateForOrganization($user, $filters);
    }

    public function create(User $user, array $data, array $files = []): Contact
    {
        return DB::transaction(function () use ($user, $data, $files) {
            $contact = $this->contacts->create([
                ...$data,
                'organization_id' => $user->organization_id,
                'owner_id' => $user->id,
            ]);

            $this->syncCustomFields($contact, $data['custom_fields'] ?? []);
            $this->storeFiles($contact, $user, $files);
            $this->log($contact, $user, 'contact.created', 'Contact created via CRM intake form.');

            return $contact->load(['files', 'customFieldValues.customField']);
        });
    }

    public function update(Contact $contact, User $user, array $data, array $files = []): Contact
    {
        return DB::transaction(function () use ($contact, $user, $data, $files) {
            $updated = $this->contacts->update($contact, $data);

            $this->syncCustomFields($updated, $data['custom_fields'] ?? []);
            $this->storeFiles($updated, $user, $files);
            $this->log($updated, $user, 'contact.updated', 'Contact record updated.');

            return $updated->load(['files', 'customFieldValues.customField']);
        });
    }

    public function delete(Contact $contact, User $user): void
    {
        DB::transaction(function () use ($contact, $user): void {
            $this->log($contact, $user, 'contact.deleted', 'Contact deleted from CRM.');
            $this->contacts->delete($contact);
        });
    }

    public function merge(Contact $primary, Contact $secondary, User $user): Contact
    {
        return DB::transaction(function () use ($primary, $secondary, $user) {
            foreach ($secondary->files as $file) {
                $file->update(['contact_id' => $primary->id]);
            }

            foreach ($secondary->customFieldValues as $value) {
                ContactCustomFieldValue::query()->updateOrCreate(
                    [
                        'contact_id' => $primary->id,
                        'custom_field_id' => $value->custom_field_id,
                    ],
                    [
                        'value' => $value->value,
                    ]
                );
            }

            $secondary->update([
                'merged_into_id' => $primary->id,
                'status' => 'merged',
            ]);

            $this->log($primary, $user, 'contact.merged', 'Secondary contact merged into primary record.', [
                'merged_contact_id' => $secondary->id,
            ]);

            return $primary->refresh()->load(['files', 'customFieldValues.customField']);
        });
    }

    private function syncCustomFields(Contact $contact, array $fields): void
    {
        foreach ($fields as $customFieldId => $value) {
            $field = CustomField::query()->find($customFieldId);

            if (! $field) {
                continue;
            }

            ContactCustomFieldValue::query()->updateOrCreate(
                [
                    'contact_id' => $contact->id,
                    'custom_field_id' => $customFieldId,
                ],
                [
                    'value' => is_array($value) ? json_encode($value) : $value,
                ]
            );
        }
    }

    private function storeFiles(Contact $contact, User $user, array $files): void
    {
        foreach ($files as $fieldName => $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            if ($fieldName === 'profile_photo') {
                $contact->update([
                    'profile_photo_path' => $file->store('contacts/profile-photos', 'public'),
                ]);

                continue;
            }

            ContactFile::query()->create([
                'contact_id' => $contact->id,
                'category' => $fieldName,
                'original_name' => $file->getClientOriginalName(),
                'disk' => 'public',
                'path' => $file->store('contacts/documents/' . $contact->id, 'public'),
                'mime_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'uploaded_by' => $user->id,
            ]);
        }
    }

    private function log(Contact $contact, User $user, string $event, string $description, array $properties = []): void
    {
        ActivityLog::query()->create([
            'organization_id' => $contact->organization_id,
            'contact_id' => $contact->id,
            'user_id' => $user->id,
            'event' => $event,
            'description' => $description,
            'properties' => $properties,
        ]);
    }
}
