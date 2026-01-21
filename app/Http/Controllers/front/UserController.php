<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\CountryModel;
use App\Models\States;
use App\Models\Area;
use App\Models\Cities;
use App\Models\TempUser;
use App\Models\Wishlist;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\Rating;
use App\Models\ServiceBooking;
use App\Models\OrderProductsModel;
use App\Models\VendorMessage;
use App\Models\Stores;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\Session;




use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm(Request $request)
    {
        $page_heading = "Hd Parts || Login";
        if (Auth::check()) {
            
            return redirect()->route('userdashboard');  
        }
        if (!$request->session()->has('url.intended') && url()->previous() !== url()->current()) {
            session(['url.intended' => url()->previous()]);
        }
        return view('front_end.auth.login', compact('page_heading'));
    }

    /**
     * Handle user login.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $intendedUrl = $request->intended_url;

        if ($intendedUrl) {
            $request->session()->put('url.intended', $intendedUrl);
        }

        $request->validate([
            'dial_code' => 'required',
            'phone' => 'required',
        ], [
            'dial_code.required' => 'The dial code is required.',
            'phone.required' => 'The phone number is required.',
        ]);
        
        $user = User::where('phone', $request->phone)
            ->where('dial_code', $request->dial_code)
            ->where('deleted', 0)
            ->first();

        if ($user) {
            // Login the user manually
            Auth::login($user);
             $gen_otp = get_otp();
            $mobile = $request->dial_code . $request->phone;
            $messagen = "OTP to confirm registration is " . $gen_otp;
            $user->user_phone_otp = $gen_otp; 
             $user->save();

             $name = $user->name ?? $user->first_name . ' ' . $user->last_name;
             $mailbody = view('email_templates.verify_mail', compact('otp', 'name'));

            if ($user->role == 2 || $user->role == 3) {
                $redirectUrl = session('url.intended', route('userdashboard'));

                return response()->json([
                    'status'       => 'success',
                    'message'      => 'Login successful! Redirecting...',
                    'redirect_url' => $redirectUrl,
                ]);
            }

            // Unauthorized role
            Auth::logout();
            return response()->json([
                'status'  => 'error',
                'message' => 'You are not authorized to access this area.',
            ], 403);
        }

        // User not found
        return response()->json([
            'status'  => 'error',
            'message' => 'Invalid phone number.',
        ], 401);

       
    }
    public function sendLoginOtp(Request $request)
    {
        $request->validate([
            'dial_code' => 'required',
            'phone'     => 'required',
        ], [
            'dial_code.required' => 'The dial code is required.',
            'phone.required'     => 'The phone number is required.',
        ]);

        $user = User::where('phone', $request->phone)
            ->where('dial_code', $request->dial_code)
            ->where('deleted', 0)
            ->first();

        if (!$user) {
            return response()->json([
                'status'  => 'user_not_found',
                'message' => 'Invalid phone number.',
            ], 200);
        }

        // Generate OTP
        $gen_otp = get_otp();
        $mobile  = $request->dial_code . $request->phone;
        $message = "OTP to confirm login is " . $gen_otp;

        // Save OTP in DB
        $user->user_phone_otp = $gen_otp;
        $user->save();

        // Send SMS
        send_normal_SMS($message, $mobile);

        // Send Email (your function)
        $otp  = $gen_otp;
        $name = $user->name ?? ($user->first_name . ' ' . $user->last_name);
        $mailbody = view('email_templates.verify_mail', compact('otp', 'name'));

        send_email($user->email, 'Verify your login OTP', $mailbody);

        return response()->json([
            'status'  => 'user_exists',
            'message' => 'OTP sent successfully. Please verify to continue.',
        ], 200);
    }

    public function confirmLoginOtp(Request $request)
    {
        $intendedUrl = $request->intended_url;

        if ($intendedUrl) {
            $request->session()->put('url.intended', $intendedUrl);
        }
        $request->validate([
            'dial_code' => 'required',
            'phone'     => 'required',
            'otp'       => 'required',
        ], [
            'dial_code.required' => 'The dial code is required.',
            'phone.required'     => 'The phone number is required.',
            'otp.required'       => 'The OTP code is required.',
        ]);

        $user = User::where('phone', $request->phone)
            ->where('dial_code', $request->dial_code)
            ->where('deleted', 0)
            ->first();

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Invalid phone number.',
            ], 401);
        }

        // Check OTP
        if ($user->user_phone_otp != $request->otp) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Invalid OTP code.',
            ], 401);
        }

        // OTP verified → clear OTP
        $user->user_phone_otp = null;
        $user->phone_verified = 1;
        $user->save();

        // Log the user in
        Auth::login($user);

        if ($user->role == 2 || $user->role == 3) {
            $redirectUrl = session('url.intended', route('userdashboard'));

            return response()->json([
                'status'       => 'success',
                'message'      => 'Login successful! Redirecting...',
                'redirect_url' => $redirectUrl,
            ]);
        }

        // Unauthorized role
        Auth::logout();
        return response()->json([
            'status'  => 'error',
            'message' => 'You are not authorized to access this area.',
        ], 403);
    }

    public function sendRegisterOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email|unique:temp_users,email',
            'dial_code'  => 'required',
            'phone'      => 'required|unique:users,phone|unique:temp_users,phone',
        ], [
            'first_name.required' => 'The first name is required.',
            'last_name.required'  => 'The last name is required.',
            'email.required'      => 'The email address is required.',
            'email.email'         => 'Please enter a valid email address.',
            'email.unique'        => 'This email address is already registered.',
            'dial_code.required'  => 'The dial code is required.',
            'phone.required'      => 'The phone number is required.',
            'phone.unique'        => 'This phone number is already registered.',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        // Generate OTP
        $gen_otp = get_otp();
        $mobile  = $request->dial_code . $request->phone;
        $message = "OTP to confirm registration is " . $gen_otp;

        // Store in temp_users (upsert in case user retries)
        TempUser::updateOrCreate(
            [
                'phone'     => $request->phone,
                'dial_code' => $request->dial_code,
            ],
            [
                'first_name' => $request->first_name,
                'last_name'  => $request->last_name,
                'email'      => $request->email,
                'user_phone_otp'        => $gen_otp,
            ]
        );

        // Send SMS
        send_normal_SMS($message, $mobile);

        // Send Email
        $otp  = $gen_otp;
        $name = $request->first_name . ' ' . $request->last_name;
        $mailbody = view('email_templates.verify_mail', compact('otp', 'name'));
        send_email($request->email, 'Verify your registration OTP', $mailbody);

        return response()->json([
            'status'  => 'otp_sent',
            'message' => 'OTP sent successfully. Please verify to continue registration.',
        ], 200);
    }

    public function confirmRegisterOtp(Request $request)
    {
        $intendedUrl = $request->intended_url;

        if ($intendedUrl) {
            $request->session()->put('url.intended', $intendedUrl);
        }
        $validator = Validator::make($request->all(), [
            'dial_code' => 'required',
            'phone'     => 'required',
            'otp'       => 'required',
        ], [
            'dial_code.required' => 'The dial code is required.',
            'phone.required'     => 'The phone number is required.',
            'otp.required'       => 'The OTP code is required.',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        // Lookup temp user
        $tempUser = TempUser::where('phone', $request->phone)
            ->where('dial_code', $request->dial_code)
            ->first();

        if (!$tempUser) {
            return response()->json([
                'status'  => 'error',
                'message' => 'No pending registration found for this phone number.',
            ], 404);
        }

        if ($tempUser->user_phone_otp  != $request->otp) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Invalid OTP code.',
            ], 401);
        }

        // OTP verified → create actual user
        $user = User::create([
            'first_name' => $tempUser->first_name,
            'last_name'  => $tempUser->last_name,
            'name'       => $tempUser->first_name.' '.$tempUser->last_name,
            'email'      => $tempUser->email,
            'dial_code'  => $tempUser->dial_code,
            'phone'      => $tempUser->phone,
            'role'       => 2,
        ]);

        // Remove temp user
        $tempUser->delete();

        // Send Welcome Email
        $name     = $user->name;
        $email    = $user->email;
        $mailbody = view('mail.registration_successful', compact('name','email','user'))->render();
        send_email($user->email, 'Welcome to Hd Parts', $mailbody);

        // Login user
        Auth::login($user);
         $redirectUrl = session('url.intended', route('userdashboard'));
        return response()->json([
            'status'  => 'success',
            'message' => 'Registration successful',
            'redirect_url' => $redirectUrl,
        ], 200);
    }





    public function dashboard()
    {
        
        if (Auth::check()) {
            
            $user = Auth::user();

            if ($user->role == 2 || $user->role == 3) {
                $page_heading = "Hd Parts || Dashboard";
                $countries = CountryModel::where(['deleted' => 0 , 'active' => 1])->get();
                $states = States::where(['deleted' => 0 , 'active' => 1])->get();
                $cities = Cities::where(['deleted' => 0, 'active' => 1])->get();
                $wishlists = Wishlist::where('user_id', Auth::id()) 
                ->join('product', 'product.id', '=', 'wishlists.product_id') 
                ->join('product_selected_attribute_list', 'product_selected_attribute_list.product_id', '=', 'product.id') 
                ->select('product.*', 'product_selected_attribute_list.*', 'wishlists.*') 
                ->get();
                $totalWishlistCount = $wishlists->count(); 
                
                $orders = OrderModel::where('orders.user_id', Auth::id())
                    ->with(['products' => function ($query) {
                        $query->join('product', 'order_products.product_id', '=', 'product.id')
                            ->join('product_selected_attribute_list', 'product.id', '=', 'product_selected_attribute_list.product_id')
                            ->select(
                                'order_products.order_id', 
                                'order_products.product_id', 
                                'order_products.quantity', 
                                'product.product_name', 
                                'product.product_desc_short as product_description', 
                                'product_selected_attribute_list.regular_price',
                                'product_selected_attribute_list.image', 
                                'product_selected_attribute_list.sale_price'
                            );
                    }])
                    ->orderBy('orders.created_at', 'desc')
                    ->get();
                    $totalOrdersCount = $orders->count();
                    
                             

               
                $bookings = ServiceBooking::join('service', 'service.id', '=', 'service_bookings.service_id')
                            ->where('service_bookings.user_id', Auth::id())
                            ->select('service_bookings.*', 'service.*','service_bookings.created_at as order_date') // select the fields you need
                            ->get();
                            $messages = VendorMessage::with('vendor')->where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
                           
                            
               
                
                $addresses = UserAddress::where('user_id', Auth::id())->get();
                return view('front_end.userdashboard', compact('user','totalOrdersCount','totalWishlistCount','addresses','orders','bookings','wishlists','page_heading','countries','states','cities','messages')); 
            } else {
                
                Auth::logout();
                return redirect()->route('home')->withErrors(['role' => 'You do not have access to the dashboard.']);
            }
        }

        
        return redirect()->route('home')->withErrors(['message' => 'You must log in to access the dashboard.']);
    }

    public function myOrders()
    {
        $user = Auth::user();
        if (!$user || ($user->role != 2 && $user->role != 3)) {
            return redirect()->route('home')->withErrors(['message' => 'You do not have access.']);
        }

        $page_heading = "Hd Parts || My Orders";
        $orders = OrderModel::where('orders.user_id', $user->id)
            ->with(['products' => function ($query) {
                $query->join('product', 'order_products.product_id', '=', 'product.id')
                    ->join('product_selected_attribute_list', 'product.id', '=', 'product_selected_attribute_list.product_id')
                    ->select(
                        'order_products.order_id', 
                        'order_products.product_id', 
                        'order_products.quantity', 
                        'product.product_name', 
                        'product.product_desc_short as product_description', 
                        'product_selected_attribute_list.regular_price',
                        'product_selected_attribute_list.image', 
                        'product_selected_attribute_list.sale_price'
                    );
            }])
            ->orderBy('orders.created_at', 'desc')
            ->get();

        return view('front_end.my_orders', compact('orders', 'page_heading', 'user'));
    }

    public function myWishlist()
    {
        $user = Auth::user();
        if (!$user || ($user->role != 2 && $user->role != 3)) {
            return redirect()->route('home')->withErrors(['message' => 'You do not have access.']);
        }

        $page_heading = "Hd Parts || My Wishlist";
        $wishlists = Wishlist::where('user_id', $user->id)
        ->join('product', 'product.id', '=', 'wishlists.product_id')
        ->join('product_selected_attribute_list', 'product_selected_attribute_list.product_id', '=', 'product.id')
        ->select('product.*', 'product_selected_attribute_list.*', 'wishlists.*')
        ->paginate(9);

        return view('front_end.my_wishlist', compact('wishlists', 'page_heading', 'user'));
    }

    public function myAddresses()
    {
        $user = Auth::user();
        if (!$user || ($user->role != 2 && $user->role != 3)) {
            return redirect()->route('home')->withErrors(['message' => 'You do not have access.']);
        }

        $page_heading = "Hd Parts || My Addresses";
        $countries = CountryModel::where(['deleted' => 0 , 'active' => 1])->get();
        $states = Area::where(['status' => 1])->get();
        $cities = Cities::where(['deleted' => 0, 'active' => 1])->get();
        $addresses = UserAddress::where('user_id', $user->id)->get();

        return view('front_end.my_addresses', compact('addresses', 'countries', 'states', 'cities', 'page_heading', 'user'));
    }

    public function accountDetails()
    {
        $user = Auth::user();
        if (!$user || ($user->role != 2 && $user->role != 3)) {
            return redirect()->route('home')->withErrors(['message' => 'You do not have access.']);
        }

        $page_heading = "Hd Parts || Account Details";
        return view('front_end.account_details', compact('user', 'page_heading'));
    }
      public function changenumber()
    {
        $user = Auth::user();
        if (!$user || ($user->role != 2 && $user->role != 3)) {
            return redirect()->route('home')->withErrors(['message' => 'You do not have access.']);
        }
        $countries = CountryModel::where(['deleted' => 0 , 'active' => 1])->get();

        $page_heading = "Hd Parts || Change Number";
        return view('front_end.change_number', compact('user', 'page_heading','countries'));
    }


    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Validate only the fields that exist in the form
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname'  => 'required|string|max:255',
            'pass'      => 'nullable|string',
            'newpass'   => 'nullable|string|min:6|same:confirm-password',
            'confirm-password' => 'nullable|string|min:6',
            'user_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'firstname.required' => 'First name is required.',
            'firstname.string'   => 'First name must be a string.',
            'firstname.max'      => 'First name must not exceed 255 characters.',
            'lastname.required'  => 'Last name is required.',
            'lastname.string'    => 'Last name must be a string.',
            'lastname.max'       => 'Last name must not exceed 255 characters.',
            'newpass.min'        => 'New password must be at least 6 characters.',
            'newpass.same'       => 'New password and confirm password must match.',
        ]);

        // Handle profile image upload
        if ($request->hasFile('user_image')) {
            $response = image_upload($request, 'users', 'user_image');
            if ($response['status']) {
                $user->user_image = $response['link'] ?? '';
            }
        }

        // Update basic profile info
        $user->first_name = $request->firstname;
        $user->last_name  = $request->lastname;
        $user->name       = $request->firstname . ' ' . $request->lastname;

        // Update password if provided
        if ($request->filled('pass') && $request->filled('newpass')) {
            if (\Hash::check($request->pass, $user->password)) {
                $user->password = \Hash::make($request->newpass);
            } else {
                return response()->json([
                    'status' => 'error',
                    'errors' => ['pass' => ['Current password is incorrect.']]
                ], 422);
            }
        }

        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully!',
            'redirect_url' => route('userdashboard'),
        ]);
    }
    public function requestPhoneChange(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'dial_code' => 'required|string',
            'phone'     => 'required|string|min:7|max:15',
        ]);

        // If same number → skip OTP
        if ($user->dial_code == $request->dial_code && $user->phone == $request->phone) {
            return response()->json([
                'status'  => 'same',
                'message' => 'Phone number is same as before.',
            ]);
        }

        // Generate OTP
        $otp = get_otp();

        // Save OTP
        $user->user_phone_otp = $otp;
        $user->save();

        // Send SMS
        $mobile = $request->dial_code . $request->phone;
        $message = "OTP to verify your new number is " . $otp;
        // send_sms($mobile, $message);

        return response()->json([
            'status'   => 'otp_sent',
            'message'  => 'OTP sent successfully!',
            'dial_code'=> $request->dial_code,
            'phone'    => $request->phone,
            'mobile'   => $mobile
        ]);
    }

    public function verifyPhoneOtp(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'otp'       => 'required|digits:4',
            'dial_code' => 'required|string',
            'phone'     => 'required|string|min:7|max:15',
        ]);

        if ($user->user_phone_otp == $request->otp) {
            // ✅ Update phone & dial_code
            $user->dial_code      = $request->dial_code;
            $user->phone          = $request->phone;
            $user->user_phone_otp = null; // clear OTP
            $user->save();

            return response()->json([
                'status'  => 'success',
                'message' => 'Phone number updated successfully!',
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Invalid OTP entered!',
            'errors' => ['otp' => ['Invalid OTP entered.']]
        ]);
    }



    

    /**
     * Show the registration form.
     *
     * @return \Illuminate\View\View
     */
    public function showRegisterForm()
    {
        $page_heading = "Hd Parts || Register";
        if (Auth::check()) {
            
            return redirect()->route('userdashboard');  
        }
        
        return view('front_end.auth.register', compact('page_heading'));
    }

    /**
     * Handle user registration.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
           // 'password' => 'required|min:6',
        ], [
            'first_name.required' => 'The first name is required.',
            'last_name.required' => 'The last name is required.',
            'email.required' => 'The email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
           // 'password.required' => 'The password is required.',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }
        
    
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'name' => $request->first_name . ' ' . $request->last_name,
           // 'phone' => $request->phone,
            'email' => $request->email,
          //  'password' => Hash::make($request->password),
            'role' => 2,
        ]);
        $name = $user->name;
        $email = $user->email; 
        $mailbody = view('mail.registration_successful', compact('name','email','user'))->render();
        send_email($user->email, 'Welcome to Hd Parts', $mailbody);
    
        Auth::login($user);
    
        return response()->json(['status' => 'success', 'message' => 'Registration successful']);
    }

    

     public function changePassword(Request $request)
    {
        // Validate the form data
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string|min:6',
            'new_password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Current password is required.',
            'new_password.required' => 'New password is required.',
            'new_password.confirmed' => 'The new password confirmation does not match.',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        // Check if the current password is correct
        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return response()->json([
                'status' => 'error',
                'errors' => [
                    'current_password' => ['The current password is incorrect.']
                ]
            ], 422);
        }

        // Update the password in the database
        Auth::user()->update([
            'password' => Hash::make($request->new_password),
        ]);

        // Return success response
        return response()->json([
            'status' => 'success',
            'message' => 'Password changed successfully!',
            'redirect_url' => route('userdashboard'), // Redirect after success
        ]);
    }
    
    

    /**
     * Logout the user.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');  
    }

    public function storeuseraddress_old(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'dial_code' => 'required|string|max:5',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'country_id' => 'required|integer',
            'state_id' => 'required|integer',
            'city_id' => 'required|integer',
            'address_type' => 'required|string',
             'location'      => 'required|string',
            'apartment'     => 'nullable|string|max:255',
            'building_name' => 'nullable|string|max:255',
            'street'        => 'nullable|string|max:255',
            'land_mark'     => 'nullable|string|max:255',
        ], [
            'full_name.required' => 'Full Name is required.',
            'dial_code.required' => 'Dial Code is required.',
            'phone.required' => 'Phone is required.',
            'address.required' => 'Address is required.',
            'country_id.required' => 'Country is required.',
            'state_id.required' => 'State is required.',
            'city_id.required' => 'City is required.',
            'address_type.required' => 'Address Type is required.',
            'location.required' => 'Location is required.',
        ]);
    
        $validated['user_id'] = Auth::id();

        
    
        $address = UserAddress::create($validated);
    
        return response()->json(['status' => 'success', 'message' => 'Address added successfully!', 'address' => $address]);
    }

    public function storeUserAddress(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            //'full_name'      => 'required|string|max:255',
            'dial_code'      => 'required|string|max:5',
            'phone'          => 'required|string|max:20',
            //'address'        => 'required|string',
            'country_id'     => 'required|integer',
            'area_id'       => 'required|integer',
            'city_id'        => 'required|integer',
            //'address_type'   => 'required|string',
            //'location'       => 'required|string',
            'apartment'      => 'nullable|string|max:255',
            'building_name'  => 'nullable|string|max:255',
            'street'         => 'nullable|string|max:255',
            'land_mark'      => 'nullable|string|max:255',
            'latitude'       => 'nullable|numeric',
            'longitude'      => 'nullable|numeric',
            'is_default'     => 'nullable|boolean',
        ], [
            'full_name.required'    => 'Full Name is required.',
            'dial_code.required'    => 'Dial Code is required.',
            'phone.required'        => 'Phone is required.',
            'address.required'      => 'Address is required.',
            'country_id.required'   => 'Country is required.',
            'area_id.required'     => 'State is required.',
            'city_id.required'      => 'City is required.',
            'address_type.required' => 'Address Type is required.',
            'location.required'     => 'Location is required.',
        ]);

        // Set the authenticated user ID
        $user_id = Auth::id();

        // Handle default address logic
        if (!empty($validated['is_default']) && $validated['is_default']) {
            UserAddress::where('user_id', $user_id)->update(['is_default' => 0]);
        }

        // Prepare data for insert
        
        $addressData = [
            'user_id'        => $user_id,
            //'full_name'      => $validated['full_name'],
            'dial_code'      => $validated['dial_code'],
            'phone'          => $validated['phone'],
          //  'address'        => $validated['address'],
            'country_id'     => $validated['country_id'],
            'area_id'       => $validated['area_id'],
            'city_id'        => $validated['city_id'],
          //  'address_type'   => $validated['address_type'],
           // 'location'       => $validated['location'],
            'apartment'      => $validated['apartment'] ?? null,
            'building_name'  => $validated['building_name'] ?? null,
            'street'         => $validated['street'] ?? null,
            'land_mark'      => $validated['land_mark'] ?? null,
             'latitude'       => $validated['latitude'] ?? null,
              'longitude'      => $validated['longitude'] ?? null,
            'is_default'     => $validated['is_default'] ?? 0,
            'status'         => 1,
        ];
        //print_r($addressData);die("here");
        // Insert into database
        $address = UserAddress::create($addressData);

        return response()->json([
            'status'  => 'success',
            'message' => 'Address added successfully!',
            'address' => $address
        ]);
    }

    
    public function edituseraddress($id)
    {
        $address = UserAddress::findOrFail($id);

        if ($address->user_id !== Auth::id()) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        return response()->json(['status' => 'success', 'address' => $address]);
    }

    public function updateuseraddress(Request $request, $id)
    {
        $address = UserAddress::findOrFail($id);

        if ($address->user_id !== Auth::id()) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            //'full_name' => 'required|string|max:255',
            'dial_code' => 'required|string|max:5',
            'phone' => 'required|string|max:20',
            //'address' => 'required|string',
            'country_id' => 'required|integer',
            'area_id' => 'required|integer',
            'city_id' => 'required|integer',
           // 'address_type' => 'required|string',
           // 'location'      => 'required|string',
            'apartment'     => 'nullable|string|max:255',
            'building_name' => 'nullable|string|max:255',
            'street'        => 'nullable|string|max:255',
            'land_mark'     => 'nullable|string|max:255',
              'latitude'       => 'nullable|numeric',
            'longitude'      => 'nullable|numeric',
             'is_default'     => 'nullable|boolean',
        ], [
            'full_name.required' => 'Full Name is required.',
            'dial_code.required' => 'Dial Code is required.',
            'phone.required' => 'Phone is required.',
            'address.required' => 'Address is required.',
            'country_id.required' => 'Country is required.',
            'area_id.required' => 'State is required.',
            'city_id.required' => 'City is required.',
            'address_type.required' => 'Address Type is required.',
             'location.required' => 'Location is required.',
        ]);

        $address->update($validated);

        return response()->json(['status' => 'success', 'message' => 'Address updated successfully!', 'address' => $address]);
    }

    public function makeDefaultAddress($id)
    {
        // Find the address
        $address = UserAddress::findOrFail($id);

        // Check if the address belongs to the current user
        if ($address->user_id !== Auth::id()) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        // Set all addresses to non-default
        UserAddress::where('user_id', Auth::id())->update(['is_default' => false]);

        // Mark this address as default
        $address->is_default = true;
        $address->save();

        return response()->json(['status' => 'success', 'message' => 'Primary address updated successfully!', 'address' => $address]);
    }
    public function orderDetails_oldd(Request $request,$id)
    {
        $page_heading = "Orders Details"; 
        
            $filter['order_id']  = $id;
            
            $page = (int)$request->page??1;
            $limit= 10;
            $offset = ($page - 1) * $limit;
             $list = OrderProductsModel::where('order_id',$id)->with('vendor','product')->get();
             $sub_orders =$list->groupBy('vendor_id');
           $all_sub_orders = [];

            foreach ($sub_orders as $vendor_id => $items) {
                $vendor = $items->first()->vendor;

                $products = [];

                foreach ($items as $val) {
                // return $val->quantity;
                    // Get the enriched product data
                    list($status, $product, $message) = ProductModel::getProductVariant($val->product_id, $val->product_attribute_id);
                    $product = process_product_data_api($product);

                    // You can merge or customize the product info with other order details
                    $product['quantity'] = $val->quantity;
                    $product['price'] = $val->price;
                    //  $customerFileUrl = $val->customer_file
                    //  ? get_uploaded_image_url($val->customer_file, 'product_image_upload_dir')
                    //  : '';
                    
                    $product['customer_notes'] = $val->customer_notes;
                    $product['customer_file'] = $val->customer_file;
                    // $product['is_ratted']=Rating::where('product_id',$val->product_id)->where('user_id',$user_id)->count() ? '1' : '0';
                    // $product->order_product_id = $val->id;

                    $products[] = $product;
                }

                $all_sub_orders[] = (object)[
                    'order_status_text' => order_status($items->first()->order_status),
                    'status' => $items->first()->order_status,
                    'productList' => $products
                ];
            }

            $sub_orders=$all_sub_orders;

             
            $list = OrderProductsModel::get_order_details($filter)->skip($offset)->take($limit)->get();
            
            $list = process_order($list);
                   
             $order = OrderModel::with('vendor.vendordata')->where('order_id', $id)->first();
        //    dd($order);
            if($request->test){
                return make_pdf($order,'','test');
            }
            if($request->d){
                return make_pdf($order,'','d');
            }

            
             
            
         
        return view('front_end.useroder',compact('page_heading','list','order','sub_orders'));
    }
    public function orderDetails(Request $request, $id)
    {
        $page_heading = "Orders Details"; 

        // Filter
        $filter['order_id'] = $id;

        // Pagination
        $page  = (int) ($request->page ?? 1);
        $limit = 10;
        $offset = ($page - 1) * $limit;

        // Fetch all order products with relations
        $orderProducts = OrderProductsModel::where('order_id', $id)
            ->with(['vendor', 'product'])
            ->get();

        // Group by vendor
        $sub_orders = $orderProducts->groupBy('vendor_id');
        $all_sub_orders = [];

        foreach ($sub_orders as $vendor_id => $items) {
            $vendor = $items->first()->vendor;
            $products = [];

            foreach ($items as $val) {
                // Get enriched product variant
                [$status, $product, $message] = ProductModel::getProductVariant(
                    $val->product_id, 
                    $val->product_attribute_id
                );

                $product = process_product_data_api($product);

                // Merge order-specific details into product
                $product['quantity']        = $val->quantity;
                $product['price']           = $val->price;
                $product['customer_notes']  = $val->customer_notes;
                $product['customer_file']   = $val->customer_file ?: null; // null if not uploaded
                $product['admin_share']     = $val->admin_share ?? null;
                $product['vendor_share']    = $val->vendor_share ?? null;
                $product['vat']             = $val->vat ?? null;
                $product['vat_amount']      = $val->vat_amount ?? null;

                $products[] = $product;
            }

            $all_sub_orders[] = (object) [
                'vendor_id'        => $vendor_id,
                'vendor_name'      => $vendor->name ?? '', // safe vendor name
                'order_status_text'=> order_status($items->first()->order_status),
                'status'           => $items->first()->order_status,
                'withdraw_status'  => $items->first()->withdraw_status ?? null,
                'reject_reason'    => $items->first()->reject_reason ?? null,
                'productList'      => $products
            ];
        }

        // Paginated order details
        $list = OrderProductsModel::get_order_details($filter)
            ->skip($offset)
            ->take($limit)
            ->get();

        $list = process_order($list);

        // Main order with vendor details
        $order = OrderModel::with('vendor.vendordata')
            ->where('order_id', $id)
            ->first();

        // Handle PDF generation cases
        if ($request->test) {
            return make_pdf($order, '', 'test');
        }
        if ($request->d) {
            return make_pdf($order, '', 'd');
        }

        

        return view('front_end.useroder', compact(
            'page_heading', 
            'list', 
            'order', 
            'all_sub_orders'
        ));
    }


    

public function invoice(Request $request,$id = '')
{
    $page_heading = "Orders Details"; 
        
    $filter['order_id']  = $id;
    
    $page = (int)$request->page??1;
    $limit= 10;
    $offset = ($page - 1) * $limit;
     $list = OrderProductsModel::where('order_id',$id)->with('product')->get();
     $sub_orders =$list->groupBy('vendor_id');
   $all_sub_orders = [];

foreach ($sub_orders as $vendor_id => $items) {
$vendor = $items->first()->vendor;

$products = [];

foreach ($items as $val) {
// return $val->quantity;
// Get the enriched product data
list($status, $product, $message) = ProductModel::getProductVariant($val->product_id, $val->product_attribute_id);
$product = process_product_data_api($product);

// You can merge or customize the product info with other order details
$product['quantity'] = $val->quantity;
 $product['price'] = $val->price;
// $product['is_ratted']=Rating::where('product_id',$val->product_id)->where('user_id',$user_id)->count() ? '1' : '0';
// $product->order_product_id = $val->id;

$products[] = $product;
}
//$storeDetails = Stores::where('vendor_id', $vendor_id)->first();
$all_sub_orders[] = (object)[


'order_status_text' => order_status($items->first()->order_status),
'status' => $items->first()->order_status,
'productList' => $products
];
}

$sub_orders=$all_sub_orders;

     
    $list = OrderProductsModel::get_order_details($filter)->skip($offset)->take($limit)->get();
    
    $list = process_order($list);
          
     $order = OrderModel::where('order_id', $id)->first();
//    dd($order);
    if($request->test){
        return make_pdf($order,'','test');
    }
    if($request->d){
        return make_pdf($order,'','d');
    }
     
    
 
 
    // 1. Render Blade view to HTML
    $html = view('front_end.useroderpdf',compact('page_heading','list','order','sub_orders'));
    // 2. Create mPDF instance
    $mpdf = new Mpdf();

    // 3. Write HTML to PDF
    $mpdf->WriteHTML($html);

    // 4. Output PDF for download
    return response($mpdf->Output('Order-Invoice.pdf', 'S')) // 'S' returns content as string
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'attachment; filename="Order-Invoice.pdf"');
}




}
