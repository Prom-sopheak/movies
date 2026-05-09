<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie; // ✅ ហៅ Model Movie មកប្រើ

class PaymentController extends Controller
{
    // 1. បង្ហាញទំព័របង់លុយ (ត្រូវដឹងថាបង់ថ្លៃរឿងមួយណា)
    public function index($id) {
        $movie = Movie::findOrFail($id);
        return view('payment.index', compact('movie'));
    }

    // 2. ដំណើរការបង់លុយ (កត់ត្រាចូល Table purchases)
    public function process(Request $request, $id) {
        $movie = Movie::findOrFail($id);
        $user = auth()->user();

        // ឆែកមើលក្រែងលោគាត់ទិញហើយ (ការពារទិញស្ទួន)
        // យើងប្រើ relationship 'purchases' ដែលបានបង្កើតក្នុង User model
        if (!$user->purchases->contains($id)) {
            
            // កត់ត្រាការទិញ (Insert into purchases table)
            // attach គឺជា function សម្រាប់ many-to-many relationship
            $user->purchases()->attach($id, ['price' => 2.99]); 
        }

        // បង់លុយចប់ បោះទៅទំព័រមើលរឿងវិញ (movie.show)
        return redirect()->route('movie.show', $id)->with('success', 'ការបង់ប្រាក់ជោគជ័យ! រីករាយទស្សនា។');
    }
}