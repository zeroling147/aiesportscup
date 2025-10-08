<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TournamentContact extends Model
{
    use HasFactory;

    protected $fillable = [
        'tournament_id',
        'contact_option',
        'contact_value',
        'sort_order'
    ];

    /**
     * Get the tournament that owns the contact.
     */
    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    /**
     * Get contact option name
     */
    public function getContactOptionNameAttribute()
    {
        $contactOptions = [
            1 => 'Facebook',
            2 => 'Twitch',
            3 => 'Instagram',
            4 => 'Youtube',
            5 => 'Discord',
            6 => 'Twitter',
            7 => 'Email',
            8 => 'Curse Voice',
            9 => 'Teamspeak',
            10 => 'Custom'
        ];

        return $contactOptions[$this->contact_option] ?? 'Unknown';
    }

    /**
     * Get contact option icon
     */
    public function getContactOptionIconAttribute()
    {
        $contactIcons = [
            1 => 'fab fa-facebook',
            2 => 'fab fa-twitch',
            3 => 'fab fa-instagram',
            4 => 'fab fa-youtube',
            5 => 'fab fa-discord',
            6 => 'fab fa-twitter',
            7 => 'fas fa-envelope',
            8 => 'fas fa-headset',
            9 => 'fas fa-microphone',
            10 => 'fas fa-link'
        ];

        return $contactIcons[$this->contact_option] ?? 'fas fa-question-circle';
    }
}