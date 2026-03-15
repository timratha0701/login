<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\coffe;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CoffeController extends Controller
{

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 0,
        ]);

        return redirect()->route('login')->with('success', 'Registration successful!');
    }

    // Show login form
    public function loginForm()
    {
        return view('auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Check role
            if (Auth::user()->role == 1) {
                // This looks for ->name('dashboard') in web.php
                return redirect()->route('dashboard.index');
            } else {
                // This looks for ->name('client.home') in web.php
                return redirect()->route('client.home');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }
    public function index()
    {
        // Your list of 16 coffees
        $coffees = [
            ['name' => 'Classic Espresso', 'price' => '3.50', 'img' => 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?w=500'],
            ['name' => 'Caramel Macchiato', 'price' => '4.95', 'img' => 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?w=500'],
            ['name' => 'Vanilla Latte', 'price' => '4.50', 'img' => 'https://images.unsplash.com/photo-1541167760496-162955ed8a9f?w=500'],
            ['name' => 'Cappuccino Supreme', 'price' => '4.25', 'img' => 'https://images.unsplash.com/photo-1534778101976-62847782c213?w=500'],
            ['name' => 'Iced Americano', 'price' => '3.95', 'img' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?w=500'],
            ['name' => 'Mocha Frappé', 'price' => '5.50', 'img' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=500'],
            ['name' => 'Cold Brew Nitro', 'price' => '5.00', 'img' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=500'],
            ['name' => 'Hazelnut Cortado', 'price' => '4.15', 'img' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=500'],
            ['name' => 'Flat White', 'price' => '4.30', 'img' => 'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?w=500'],
            ['name' => 'Irish Cream Coffee', 'price' => '5.25', 'img' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=500'],
            ['name' => 'Turkish Delight', 'price' => '3.80', 'img' => 'https://images.unsplash.com/photo-1544787210-22bb84457375?w=500'],
            ['name' => 'Pumpkin Spice', 'price' => '5.95', 'img' => 'https://images.unsplash.com/photo-1541167760496-162955ed8a9f?w=500'],
            ['name' => 'Affogato Bliss', 'price' => '6.50', 'img' => 'https://images.unsplash.com/photo-1594631252845-29fc4586c552?w=500'],
            ['name' => 'Matcha Latte', 'price' => '5.25', 'img' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=500'],
            ['name' => 'White Mocha', 'price' => '5.10', 'img' => 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?w=500'],
            ['name' => 'House Drip', 'price' => '2.50', 'img' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=500'],
        ];

        return view('client.menu', compact('coffees'));


    }
    // about
    public function aboutus()
    {
        return view('client.about');
    }
    // location
    public function location()
    {
        // You can add more branches here later
        $branch = [
            'name' => 'Aroma Bliss - Phnom Penh Central',
            'address' => 'Preah Monivong Blvd (93), Phnom Penh, Cambodia',
            'phone' => '+855 23 456 789',
            'hours' => '7:00 AM - 9:00 PM',
            'map_link' => 'https://www.google.com/maps/dir//Phnom+Penh,+Cambodia/'
        ];

        return view('client.location', compact('branch'));
    }
    public function contact()
    {
        return view('client.contact');
    }

    public function sendContact(Request $request)
    {
        // Logic to save message or send email goes here
        return back()->with('success', 'Thank you ! Your message has been sent.');
    }
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate the user session
        $request->session()->invalidate();

        // Regenerate the CSRF token for security
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully!');
    }
    //   public function dashboard()
// {
//     $products = coffe::all();
//     $users = User::all();
//     $orders = Order::with('user')->get();

    //     return view('admin.dashboard', compact('products','users','orders'));
// }

    public function indexx()
    {
        $categories =Category::all();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        User::create($request->all());

        return redirect()->route('categories.index')
                         ->with('success', 'Category Created Successfully');
    }

    public function edit( Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category$category)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $category->update($request->all());

        return redirect()->route('categories.index')
                         ->with('success', 'Category Updated Successfully');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')
                         ->with('success', 'Category Deleted Successfully');
    }
}
