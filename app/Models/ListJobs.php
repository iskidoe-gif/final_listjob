<?php
namespace App\Models;

use Database\Factories\ListJobsFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListJobs extends Model
{
    /** @use HasFactory<ListJobsFactory> */
    use HasFactory;

    protected $table = 'list_jobs';

    protected $fillable = [
        'title',
        'salary',
        'job_description',
    ];
}
