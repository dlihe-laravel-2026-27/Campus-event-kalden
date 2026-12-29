<?php

namespace App\Http\Controllers;

use App\Models\User;

abstract class Controller
{
    // Protected only allows to use the current function in the current folder which controller folder.
    // Public allows you to use the function in all the code.
    protected function currentStudent(): User
    {
        return User::where('email', 'student@example.com')->firstOrFail(); 
    }
}
