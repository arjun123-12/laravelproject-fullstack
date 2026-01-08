<?php

namespace App\Http\Controllers;



use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Routing\RedirectController;
use Illuminate\Support\Facades\Hash;

class VendorController extends Controller
{
    public function signup()
    {
        return view('vendor/signup');
    }
    public function register(Request $request)
    {
        $request->validate([
            "fullname" => "required",
            "phone" => "required|regex:/^[0-9]{10}$/|unique:vendors,phone",
            "email" => "required|email|unique:vendors,email",
            "password" => "required",
            "address" => "required",
        ]);
        Vendor::create([
            "fullname" => $request->fullname,
            "phone" => $request->phone,
            "email" => $request->email,
            "password" => Hash::make($request->password),
            "address" => $request->address,
        ]);

        return redirect('vendor/signup')->with('msg', 'Registration Successful');
    }


    public function login()
    {
        return view('vendor/login');
    }

    public function login_create(Request $request)
    {
        $request->validate([
            "phone" => "required",
            "password" => "required",
        ]);

        $checkVendor = Vendor::where(['phone' => $request->phone])->first();

        // dd($checkVendor);

        if ($checkVendor && Hash::check($request->password, $checkVendor->password)) {

            if ($checkVendor->status == "verified") {
                // session(['vendorLogin' => true]);
                // session(['vendorName' => $checkVendor->fullname]);
                // session(['vendorId' => $checkVendor->v_id]);
                session([
                    'vendorLogin' => true,
                    'vendorName'  => $checkVendor->fullname,
                    'vendorId'    => $checkVendor->v_id, // 🔥 THIS LINE FIXES EVERYTHING
                ]);

                return redirect('vendor')->with('msg', 'Login successful');
            } else {
                return redirect('vendor/login')->with('msg', 'Your account is not verified yet');
            }
        } else {
            return redirect('vendor/login')->with('msg', 'Login failed, please try again');
        }
    }


    public function logout()
    {
        session()->forget(['vendorLogin', 'vendorName', 'vendorId']);
        return redirect('vendor/login');
    }

    public function forget()
    {
        return view('vendor/forget');
    }

    public function index()
    {
        return view('vendor/index');
    }



    public function orders()
    {
        return view('vendor/orders');
    }

    public function orderdetail()
    {
        return view('vendor/order-detail');
    }

    public function users()
    {
        return view('vendor/users');
    }

    public function profile()
    {

        // dd(session('vendorId'));
        $v_id = session()->get('vendorId');
        $vendor = Vendor::find($v_id);
        return view('vendor/profile', compact('vendor'));
    }

    public function updateProfile(Request $request)
    {
        $v_id = session('vendorId');
        $vendor = Vendor::find($v_id);

        // $image = $vendor->image;
        // if ($request->hasFile('profile_image')) {
        //     $image = $request->file('profile_image')->store('vendor', 'public');
        // }
        $request->validate([
            'fullname' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'id_number' => 'required',
            'bussiness_name' => 'required',
            'bussiness_type' => 'required',
            'gst_number' => 'required',
            'business_category' => 'required',
            'bank_account_no' => 'required',
            'payment_method' => 'required',
        ]);

        $vendor->update([
            'id_number' => $request->id_number,
            'fullname' => $request->fullname,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'business_name' => $request->bussiness_name,
            'bussiness_type' => $request->business_type,
            'gst_number' => $request->gst_number,
            'bussiness_category' => $request->business_category,
            'bank_account_no' => $request->bank_account,
            'payment_method' => $request->payment_method,
            // 'image' => $image
        ]);

        return redirect('vendor/profile')->with('msg', 'Profile Updated Successfully');
    }
}
