<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class PatientArchive extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'description',
        'user_id',
        'patient_id',
        'storage_location',
        'file_url',
    ];

    protected $appends = ['public_url'];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function publicUrl(): Attribute
    {
        return Attribute::make(
            get: function ($a) {
                return '/patient-archives/'.$this->id;
                /* $url = Cache::get("archive-urls:{$this->id}"); */
                /* if ($url) { */
                /*     return $url; */
                /* } */
                /* $url = Storage::url($this->file_url); */
                /* Cache::set("archive-urls:{$this->id}", $url, now()->addDay()); */
                /**/
                /* return $url; */
                /* return match ($a->storage_location) { */
                /*     'cloudinary' => Storage::disk('cloudinary')->url($a->file_url), */
                /*     'google' => Storage::disk(), */
                /*     'local' => Storage::url($a->file_url), */
                /* }; */
            },
        );
    }

    public static function uploadDocument(UploadedFile $file)
    {
        /* $disk = config('services.default_archive_disk', 'cloudinary'); */
        /* $result = null; */
        /* if ($disk == 'google') { */
        /*     dump('hello'); */
        /* } */
        /**/
        /* if ($disk == 'cloudinary') { */
        /*     $result = cloudinary()->uploadApi()->upload($file->getClientOriginalName(), []); */
        /*     dump($result); */
        /**/
        /*     return $result; */
        /* } */
        /* dump($result); */
        $result = $file->storeAs('patient-archives', $file->hashName());

        return [$result, 'local'];
    }
}
