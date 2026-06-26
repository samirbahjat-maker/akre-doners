<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
  public function login()
  {
    return view("users.login");
  }
  public function register()
  {
    return view("users.register");
  }
  public function hospitals()
  {
    return view("users.hospitals");
  }
  public function userprofile(){
    return view('users.usersprofile');
  }
  public function posts(){
    return view('users.showposts');
  }
  public function forgetpass(){
    return view('users.forgot-password');
  }
  public function avusers(){
    return view('users.availableusers');
  }
  public function contact(){
    return view('users.contact');
  }
  public function home(){
    return view('welcome');
  }
}
