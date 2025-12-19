<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function companyInfo()
    {
        return view('pages.company-info');
    }

    public function helpSupport()
    {
        return view('pages.help-support');
    }

    public function customerCare()
    {
        return view('pages.customer-care');
    }

    public function privacyPolicy()
    {
        return view('pages.privacy-policy');
    }

    public function termsConditions()
    {
        return view('pages.terms-conditions');
    }
}
