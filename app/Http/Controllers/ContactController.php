<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
class ContactController extends Controller
{
    public function admin(){

        $contacts = Contact::all();
        return view('admin.contact.index' , compact('contacts'));
    }
     public function User(){

        $contacts = Contact::all();
        return view('User.contact' , compact('contacts'));
    }

    public function create(){

        return view('User.contact');
    }


    public function store(REQUEST $request){

        $request-> validate([

            'name' =>'required|string|max:225',
            'email' => 'required|email',
            'subject' =>'required|string',
            'message' => 'required|string|max:500',

        ]);
       Contact::create($request->only('name', 'email','subject', 'message'));

       return view('User.contact');
      
    //   return redirect()->route('User.Contact')->with('Sucess' , 'Contact created successfully.');
     }
     public function edit(REQUEST $request , $id){
   $contacts = Contact::FindorFails($id);
  return view('contacts.edit', compact('contacts'));
     }


     public function update(REQUEST $request , $id){

  $request-> validate([

            'name' =>'required|string|max:225',
            'email' => 'required|email',
            'subject' =>'required|string',
            'message' => 'required|string|max:500',

        ]);
         $contacts = Contact::FindorFails($id);
$contact->update($request->all());
           return view('User.contact');
      
    //   return redirect()->route('User.Contact')->with('Sucess' , 'Contact created successfully.');

     }
         public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('contacts.index')->with('success', 'Contact deleted successfully.');
    }

}
