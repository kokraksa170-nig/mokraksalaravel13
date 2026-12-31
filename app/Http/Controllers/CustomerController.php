<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
class CustomerController extends Controller
{
    public function contact()
    {
        return "Add Customer Service";
    }
    public function about()
    {
        return view('contact'); 
    }
        public function store()
    {
        return view('customer.add_customer'); 
    }
        public function show()
    {
        return view('customer.list_customer'); 
    }
}
