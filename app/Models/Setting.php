<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'flag'];

    /**
     * Get a setting value by key
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function getValueByKey($key, $default = null)
    {
        // Try to get from cache first
        if (Cache::has('settings_' . $key)) {
            return Cache::get('settings_' . $key);
        }

        // If not in cache, retrieve from database
        $setting = self::where('key', $key)->first();
        $value = $setting ? $setting->value : $default;
        
        // Store in cache for future requests
        Cache::put('settings_' . $key, $value, now()->addDay());
        
        return $value;
    }

    /**
     * Set a setting value
     *
     * @param string $key
     * @param mixed $value
     * @param string $flag
     * @return Setting
     */
    public static function setValueByKey($key, $value, $flag = 'public')
    {
        $setting = self::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'flag' => $flag]
        );

        // Update cache
        Cache::put('settings_' . $key, $value, now()->addDay());
        
        return $setting;
    }
}
