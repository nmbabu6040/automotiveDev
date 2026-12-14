<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'inventory_id' => [
                'required',
                'integer',
                Rule::exists('inventories', 'id')->where('status', 1),
            ],

            'inquiry_type' => [
                'required',
                Rule::in([
                    'Request More Information',
                    'Schedule Test Drive',
                    'Make an Offer',
                    'Trade-in Appraisal',
                ]),
            ],

            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],

            'preferred_date' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],

            'message' => ['nullable', 'string', 'max:3000'],
        ]);

        // Logged-in customer হলে তার user_id যুক্ত হবে
        $validated['user_id'] = auth()->id();

        Inquiry::create($validated);

        return back()->with(
            'success',
            'Your inquiry has been submitted successfully!'
        );
    }
}
