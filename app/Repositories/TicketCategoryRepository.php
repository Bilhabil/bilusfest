<?php

namespace App\Repositories;

use App\Models\TicketCategory;

class TicketCategoryRepository
{
    public function getAll()
    {
        return TicketCategory::with('event')->latest()->paginate(10);
    }

    public function store(array $data)
    {
        $data['sold'] = 0;

        $ticketCategory = TicketCategory::create($data);
        $ticketCategory->syncAvailabilityStatus($data['status'] ?? 'active');

        return $ticketCategory;
    }

    public function update(TicketCategory $ticketCategory, array $data)
    {
        $ticketCategory->update($data);
        $ticketCategory->syncAvailabilityStatus($data['status'] ?? $ticketCategory->status);

        return true;
    }

    public function delete(TicketCategory $ticketCategory)
    {
        return $ticketCategory->delete();
    }
}
