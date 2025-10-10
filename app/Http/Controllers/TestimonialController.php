<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    /**
     * Display all testimonials in admin panel.
     */
    public function index()
    {
        $testimonials = Testimonial::latest()->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    /**
     * Display testimonials for front-end users (approved only).
     */
    public function User()
    {
  $testimonials = Testimonial::where('status', 'approved')->latest()->get();
    return view('User.index', compact('testimonials'));
    }

    /**
     * Show the form for creating a new testimonial (optional for admin, if needed).
     */
    public function create()
    {
        return view('admin.testimonials.create');
    }

    /**
     * Store a new testimonial from user submission.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['name', 'email', 'message']);
        $data['role'] = 'Customer';
        $data['status'] = 'pending';

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('img'), $imageName);
            $data['image'] = 'img/' . $imageName;
        } else {
            $data['image'] = 'img/defultimages.png';
        }

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')
                         ->with('success', 'Testimonial status Submit successfully.');
                        
                        
                        }

    /**
     * Show the edit form for admin (optional if only status is updated).
     */
    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    /**
     * Update only the status of a testimonial (admin only).
     */
    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'status' => 'required|in:pending,approved',
        ]);

        $testimonial->status = $request->status;
        $testimonial->save();

        return redirect()->route('admin.testimonials.index')
                         ->with('success', 'Testimonial status updated successfully.');
    }

    /**
     * Delete a testimonial (admin only).
     */
    public function destroy(Testimonial $testimonial)
    {
        // Delete image if exists and not default
        if ($testimonial->image && $testimonial->image != 'img/defultimages.png') {
            $oldImagePath = public_path($testimonial->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
                         ->with('success', 'Testimonial deleted successfully.');
    }
}
