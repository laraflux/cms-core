<?php

namespace LaraFlux\CmsCore\Http\Controllers\Admin;

use Illuminate\Routing\Controller;

class MediaController extends Controller
{
	public function index(){
		return view('admin.media.index');
	}
}
