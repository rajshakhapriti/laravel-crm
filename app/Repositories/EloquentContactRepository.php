<?php

namespace App\Repositories;

use App\Models\Contact;
use App\Models\User;
use App\Repositories\Contracts\ContactRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentContactRepository implements ContactRepositoryInterface
{
    public function paginateForOrganization(User $user, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return Contact::query()
            ->with(['files', 'customFieldValues.customField'])
            ->where('organization_id', $user->organization_id)
            ->when($filters['search'] ?? null, function ($query, $search): void {
                $query->where(function ($innerQuery) use ($search): void {
                    $innerQuery
                        ->where('first_name', 'like', '%' . $search . '%')
                        ->orWhere('last_name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('company', 'like', '%' . $search . '%');
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['source'] ?? null, fn ($query, $source) => $query->where('source', $source))
            ->whereNull('merged_into_id')
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data): Contact
    {
        return Contact::query()->create($data);
    }

    public function update(Contact $contact, array $data): Contact
    {
        $contact->update($data);

        return $contact->refresh();
    }

    public function delete(Contact $contact): void
    {
        $contact->delete();
    }

    public function findForOrganization(int $id, int $organizationId): Contact
    {
        return Contact::query()
            ->with(['files', 'customFieldValues.customField.options', 'activityLogs'])
            ->where('organization_id', $organizationId)
            ->findOrFail($id);
    }
}
