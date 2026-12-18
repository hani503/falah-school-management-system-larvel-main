<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\View\View;

class PublicSchoolController extends Controller
{
    public function show(School $school): View
    {
        abort_unless($school->status === 'active', 404);

        return view('schools.public', [
            'school' => $school,
        ]);
    }
}
