<?php

namespace App\Repositories\Contracts;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ContactRepositoryInterface
{
    public function paginateForOrganization(User $user, array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function create(array $data): Contact;

    public function update(Contact $contact, array $data): Contact;

    public function delete(Contact $contact): void;

    public function findForOrganization(int $id, int $organizationId): Contact;
}
