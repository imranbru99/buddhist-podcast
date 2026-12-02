<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DharmaEpisode extends Model
{
    protected $table = 'dharma_episodes';

    protected $fillable = ['talk_title', 'speaker_name', 'tradition', 'heard_on', 'paused_minute', 'finished', 'takeaway'];

    protected $casts = ['heard_on' => 'date', 'finished' => 'boolean'];
}
