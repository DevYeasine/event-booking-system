<?php

namespace App\Traits;

trait CommonQueryScopes
{
    public function scopeFilterByDate($query, $date)
    {
        return $query->whereDate('created_at', $date);
    }

    public function scopeSearchByTitle($query, $searchTerm)
    {
        return $query->where('title', 'like', '%' . $searchTerm . '%');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}