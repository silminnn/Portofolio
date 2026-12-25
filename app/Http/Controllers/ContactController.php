<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\SocialLink;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Show the Contact page.
     */
    public function index(): View
    {
        $contact = Contact::first();
        $socialLinks = SocialLink::active()->ordered()->get();

        return view('public.contact', compact('contact', 'socialLinks'));
    }
}
