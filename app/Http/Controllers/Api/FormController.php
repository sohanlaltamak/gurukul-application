<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SellerForm;
use App\Models\PartyDetail;
use App\Models\Classes;
use App\Models\Subject;
use App\Models\SampleBooksNew;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class FormController extends Controller
{
    public function submitSchoolForm(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'visited_area' => 'required|string',
            'school_name' => 'required|string',
            'sch_category' => 'required|string',
            'address' => 'required|string',
            'pincode' => 'required|string',
            'sch_phone' => 'nullable|string',
            'sch_mobile' => 'nullable|string',
            'sch_email' => 'nullable|email',
            'district' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'visit_purpose' => 'required|string',
            'visit_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $user = $request->user();

        // Get next visit number
        $visitNo = SellerForm::where('seller_id', $user->id)->max('visit_no') + 1;

        $formData = $request->all();
        $formData['seller_id'] = $user->id;
        $formData['visit_no'] = $visitNo;
        $formData['visit_count'] = $request->visit_count ?? '0';

        // Handle file uploads
        if ($request->hasFile('order_images')) {
            $images = [];
            foreach ($request->file('order_images') as $image) {
                $path = $image->store('order_images', 'public');
                $images[] = $path;
            }
            $formData['order_images'] = json_encode($images);
        }

        $form = SellerForm::create($formData);

        return response()->json([
            'status' => true,
            'message' => 'School form submitted successfully',
            'data' => ['form_id' => $form->form_id]
        ]);
    }

    public function submitPartyForm(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'party_name' => 'required|string',
            'concern_person' => 'required|string',
            'address' => 'required|string',
            'party_phone' => 'required|string',
            'party_email' => 'nullable|email',
            'p_state' => 'required|string',
            'p_district' => 'required|string',
            'p_city' => 'required|string',
            'visit_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $user = $request->user();
        $formData = $request->all();
        $formData['seller_id'] = $user->id;

        $party = PartyDetail::create($formData);

        return response()->json([
            'status' => true,
            'message' => 'Party form submitted successfully',
            'data' => ['party_id' => $party->id]
        ]);
    }

    public function getMyForms(Request $request)
    {
        $user = $request->user();

        $forms = SellerForm::where('seller_id', $user->id)
                          ->orderBy('visit_date', 'desc')
                          ->paginate(20);

        return response()->json([
            'status' => true,
            'data' => [
                'forms' => $forms->items(),
                'pagination' => [
                    'current_page' => $forms->currentPage(),
                    'total_pages' => $forms->lastPage(),
                    'per_page' => $forms->perPage(),
                    'total' => $forms->total(),
                ]
            ]
        ]);
    }

    public function getFormDetails(Request $request, $formId)
    {
        $user = $request->user();

        $form = SellerForm::where('form_id', $formId)
                         ->where('seller_id', $user->id)
                         ->first();

        if (!$form) {
            return response()->json([
                'status' => false,
                'message' => 'Form not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => ['form' => $form]
        ]);
    }

    public function getClassesSubjects()
    {
        $classes = Classes::all();
        $subjects = Subject::all();

        return response()->json([
            'status' => true,
            'data' => [
                'classes' => $classes,
                'subjects' => $subjects
            ]
        ]);
    }

    public function getSampleBooks()
    {
        $books = SampleBooksNew::where('is_deleted', 0)->get();

        return response()->json([
            'status' => true,
            'data' => ['books' => $books]
        ]);
    }
}
