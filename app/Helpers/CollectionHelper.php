<?php

namespace App\Helpers;

class CollectionHelper
{
    /**
     * Safely pluck values from a collection that might be null
     */
    public static function safePluck($collection, $key)
    {
        if (!$collection) {
            return [];
        }
        
        return $collection->pluck($key)->toArray();
    }
    
    /**
     * Safely get JSON encoded data from a collection that might be null
     */
    public static function safeJson($collection, $key = null)
    {
        if (!$collection) {
            return '[]';
        }
        
        if ($key) {
            return json_encode($collection->pluck($key)->toArray());
        }
        
        return json_encode($collection->toArray());
    }
}
