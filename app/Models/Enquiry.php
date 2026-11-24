<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'dial_code',
        'mobile',
        'url',
        'service',
        'requirement',
        'extra_data',
        'ip_address',
        'user_agent',
        'source_form',
        'source_url',
        'status',
        'remarks',
    ];

    protected $casts = [
        'extra_data' => 'array',
    ];

    /** extra_data key holding the stored resume path (see EnquiryService) */
    public const RESUME_KEY = 'resume_file';

    /** Path of the uploaded resume on the "local" disk, or null */
    public function resumePath(): ?string
    {
        return $this->extra_data[self::RESUME_KEY] ?? null;
    }

    /** extra_data without internal keys, for showing to people */
    public function visibleExtraData(): array
    {
        return array_diff_key($this->extra_data ?? [], [self::RESUME_KEY => true]);
    }
}
