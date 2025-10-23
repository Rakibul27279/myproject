<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
class CustomerController extends Controller
{
	public function menu() {
	         
	           return view('menu');
	}

	public function searchPage() {
	
	          return view('search');
	}

	public function addPage(){
	          return view('add_customer');
	
	}

	public function store(Request $request) {
		Customer::create($request->all());
		return back()->with('success', 'Customer added Successfully');

	}

	public function search(Request $request) {
		$customers = Customer::where('name', 'like', '%'.$request->name.'%')
			->orWhere('contact_number', 'like', '%'.$request->contact.'%')
		        ->orWhere('pon', 'like', '%'.$request->pon.'%')
		        ->orWhere('mac', 'like', '%'.$request->mac.'%')
		        ->orWhere('sn', 'like', '%'.$request->sn.'%')
                        ->get();

		return view('search', compact('customer'));

	}
}
