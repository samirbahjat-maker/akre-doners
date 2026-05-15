<?php

namespace App\Http\Controllers;

use App\Models\Recipient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{

    public function login()
    {
        return view("admins.login");
    }
    public function register()
    {
        return view("admins.register");
    }
    public function home()
    {
        return view("admins.adminhome");
    }
    public function adddonatin()
    {
        return view("admins.adddonation");
    }
    public function adminprofile()
    {
        return view("admins.adminprofile");
    }
    public function alldonations()
    {
        return view("admins.alldonations");
    }
    public function addrecipients()
    {
        return view("admins.addrecipients");
    }
    public function allrecipients()
    {
        return view("admins.allrecipients");
    }
    public function allrequest()
    {
        return view("admins.allrequest");
    }
    public function recipientsmovments()
    {
        return view("admins.recipientsmovment");
    }
    public function inventory()
    {
        return view("admins.inventory");
    }
    public function inventory_mov()
    {
        return view('admins.inventory-movments');
    }
    public function usersrecord()
    {
        return view('admins.usersrecord');
    }
    public function inactive()
    {
        return view('admins.inactive');
    }
    public function banned()
    {
        return view('admins.banneduser');
    }
    public function adminsrecords()
    {
        return view('admins.adminsrecord');
    }
    public function reports()
    {
        return view('admins.reports');
    }
     public function posts()
    {
        return view('admins.posts');
    }
    public function addnewuser(){
        return view('admins.addnewuser');
    }
    public function exunits() {
        return view('admins.exunits');
    }
    public function addnewadmin() {
        return view('admins.addnewadmin');
    }
    public function allpost() {
        return view('admins.allposts');
    }
    
    // parameters
    public function recipients($id)
    {
        // Mark notification as read

        // $notification = Auth::guard('admin')->user()->notifications()->find($notification);
        // if ($notification) {
        //     $notification->markAsRead();
        // }

        // Load recipient
        $recipient = Recipient::findOrFail($id);

        return view('admins.recipientsid', [
            'recipient' => $recipient
        ]);
    }
    // end parametars

}
