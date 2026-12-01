<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'emp_code',
        'name',
        'email',
        'phone',
        'department',
        'designation',
        'status',
    ];

    /**
     * Get the tasks assigned to the employee.
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
