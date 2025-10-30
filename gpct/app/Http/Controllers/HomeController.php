<?php

namespace App\Http\Controllers;

use App\Models\SerialNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Response;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Gallery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Validator;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */


    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return redirect()->route('serialnumber.index');
    }

    public function confirm_sno(Request $request)
    {
        // Log::info('Serial Number Verification Request:', [
        //     'all_data' => $request->all(),
        //     'headers' => $request->headers->all(),
        //     'method' => $request->method(),
        //     'url' => $request->fullUrl(),
        //     'ajax' => $request->ajax(),
        //     'wants_json' => $request->wantsJson(),
        //     'content_type' => $request->header('Content-Type')
        // ]);

        // $request->dd();
        
        $serial_number = $request->input('serialnumber');
        
        // Validate input
        if (empty($serial_number)) {
            return response()->json([
                'success' => false,
                'message' => 'Serial number is required'
            ], 422);
        }
        
        $result = SerialNumber::where('serial_number', '=', $serial_number)->first();
        
        if ($result === null) {
            return response()->json([
                'success' => false,
                'message' => 'Serial Number does not exist'
            ], 404);
        } else {
            return response()->json([
                'success' => true,
                'message' => 'VERIFIED',
                'data' => [
                    'serial_number' => $result->serial_number,
                    'description' => $result->description
                ]
            ]);
        }
    }


    public function Sendemail(Request $request)
    {


        $rules = [
            'email' => 'required',
            'fname' => 'required',
            'topic' => 'required',

        ];

        $error = Validator::make($request->all(), $rules);

        if ($error->fails()) {
            return Response::json(['errors' => $error->errors()->all()]);
        }
        $data = [
            'fname' => $request->input('fname'),
            'email' => $request->input('email'),
            'company' => $request->input('company'),
            'lname' => $request->input('lname'),
            'bphone' => $request->input('bphone'),
            'jtitle' => $request->input('jtitle'),
            'street1' => $request->input('street1'),
            'street2' => $request->input('street2'),
            'street3' => $request->input('street3'),
            'city' => $request->input('city'),
            'state' => $request->input('state'),
            'postal_code' => $request->input('postal_code'),
            'country' => $request->input('country'),
            'topic' => $request->input('topic'),
            'desc' => $request->input('desc'),
            'contact_method' => $request->input('contact_method'),
        ];
        if ($this->send($data)) {
            return response()->json([

                'success' => 'Your Message has been sent Successfully.',

            ]);
        } else {
            return response()->json([

                'error' => 'Message not Sent.',

            ]);
        }
    }
   public function send($data)
    {
        Mail::send('mail.email', $data, function ($message) use ($data) {
            $message->to('ceo@yokohama.si')->subject($data['topic']);
            $message->from("ceo@yokohama.si", $data['fname'] . " " . $data['lname']);
        });
        return true;
    }


    public function AdminIndex()
    {
        $users = User::all();
        return view('admin.index', compact('users'));
    }
    public function AdminStore(Request $request)
    {
        $data = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password'))
        ];

        DB::table('users')->insert($data);
        return redirect()->back();
    }
    public function AdminUpdate(Request $request)
    {
        $user = User::findOrFail($request->category_id);
        $user->update([

            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),

        ]);

        return back();
    }

    public function AdminDestroy(Request $request)
    {
        $user = User::findOrFail($request->category_id);
        $user->delete();

        return back();
    }


    public function generateUniqueFileName($file, $destinationPath)
    {
        $initial = "condoriental_";
        $name = $initial . bin2hex(random_bytes(8)) . time() . '.' . $file->getClientOriginalExtension();
        if ($file->move(public_path() . $destinationPath, $name)) {
            return $name;
        } else {
            return null;
        }
    }
    public function gallery()
    {
        $images = Gallery::all();
        return view('gallery.index', compact('images'));
    }
    public function galleryFront()
    {
        $images = Gallery::all();
        return view('gallery', compact('images'));
    }
    public function galleryDestroy(Request $request, $id)
    {
        $images = Gallery::findOrFail($id);
        $images->delete();

        return back();
    }
    public function galleryStore(Request $request)
    {
        if ($request->hasFile('image')) {
            $filePath = $request->file('image');
            $imagefolder = '/Gallery';
            foreach ($filePath as $img) {
                $gallery = new Gallery();
                $gallery->image = $this->generateUniqueFileName($img, $imagefolder);
                $gallery->save();
            }
        }

        return redirect()->back();
    }

    public function home()
    {
        return view('index');
    }

    /**
     * Display the about page
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Display the services page
     */
    public function services()
    {
        return view('services');
    }

    /**
     * Display the references page
     */
    public function references()
    {
        return view('references');
    }

    /**
     * Display the contact page
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Display the privacy policy page
     */
    public function privacy()
    {
        return view('privacy');
    }

    /**
     * Display the terms of service page
     */
    public function terms()
    {
        return view('terms');
    }

    /**
     * Get full name with title
     */
    private function getFullName($title, $firstName, $lastName)
    {
        $titles = [
            'mr' => 'Mr.',
            'mrs' => 'Mrs.',
            'ms' => 'Ms.',
            'dr' => 'Dr.',
            'prof' => 'Prof.'
        ];

        return $titles[$title] . ' ' . $firstName . ' ' . $lastName;
    }

    /**
     * Get interest label
     */
    private function getInterestLabel($interest)
    {
        $interests = [
            'financial-consulting' => 'Financial Consulting',
            'company-formation' => 'Company Formation',
            'fiduciary-services' => 'Fiduciary Services',
            'international-trade' => 'International Trade',
            'business-development' => 'Business Development',
            'other' => 'Other'
        ];

        return $interests[$interest];
    }

    /**
     * Send email notification
     */
    private function sendEmailNotification($data)
    {
        $toEmail = env('MAIL_FROM_ADDRESS');
        $toName = env('MAIL_FROM_NAME');

        Mail::send('mail.contact', $data, function($message) use ($toEmail, $toName, $data) {
            $message->to($toEmail, $toName)
                    ->subject('New Contact Form Submission - ' . $data['fullName'])
                    ->replyTo($data['email'], $data['fullName']);
        });
    }

    public function store(Request $request)
    {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|in:mr,mrs,ms,dr,prof',
            'firstName' => 'required|string|max:100',
            'lastName' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:100',
            'interest' => 'required|string|in:financial-consulting,company-formation,fiduciary-services,international-trade,business-development,other',
            'message' => 'required|string|max:1000',
            'privacy' => 'required|accepted'
        ], [
            'title.required' => 'Please select your title.',
            'firstName.required' => 'First name is required.',
            'lastName.required' => 'Last name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Phone number is required.',
            'city.required' => 'City is required.',
            'interest.required' => 'Please select your area of interest.',
            'message.required' => 'Please enter your message.',
            'privacy.required' => 'You must accept the privacy policy.',
            'privacy.accepted' => 'You must accept the privacy policy.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()->first()
            ], 422);
        }

        try {
            // Prepare the data
            $contactData = [
                'title' => $request->title,
                'firstName' => $request->firstName,
                'lastName' => $request->lastName,
                'fullName' => $this->getFullName($request->title, $request->firstName, $request->lastName),
                'email' => $request->email,
                'phone' => $request->phone,
                'city' => $request->city,
                'interest' => $this->getInterestLabel($request->interest),
                'message' => $request->message,
                'submitted_at' => now()->format('F j, Y \a\t g:i A'),
                'ip_address' => $request->ip()
            ];

            // Send email notification
            $this->sendEmailNotification($contactData);

            // Here you can also save to database if needed
            // $this->saveToDatabase($contactData);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your message! We will get back to you soon.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Contact form error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'errors' => 'Sorry, there was an error sending your message. Please try again later.'
            ], 500);
        }
    }

}
