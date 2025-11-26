<?php

namespace LaraFlux\CmsCore\Http\Controllers\Admin;

use Illuminate\Routing\Controller; 

class AdminController extends Controller
{
    public function dashboard(){
        return view('cms::admin.dashboard');
    }
}
