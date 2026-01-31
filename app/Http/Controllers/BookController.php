<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Book;
class BookController extends Controller
{
    public function book()
    {
        return view('book');
    }  
    public function addbook(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|max:13|unique:books',
            'category' => 'required|string|max:100',
            'language' => 'required|string|max:50',
            'quantity' => 'required|integer|min:1',
            'image' => 'nullable|image|max:2048'
        ]);

        // Create a new book instance and save to the database
        $book = new Book();
        $book->title = $validatedData['title'];
        $book->author = $validatedData['author'];
        $book->isbn = $validatedData['isbn'];
        $book->category = $validatedData['category'];
        $book->language = $validatedData['language'];
        $book->quantity = $validatedData['quantity'];

        // Handle file upload if an image is provided
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $book->image = $filename;
        }
        $book->save();

        // Redirect to a desired route with a success message
        if ($book) {
            return redirect()->back()->with('success', 'Book added successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to add book. Please try again.');
        }
    } 
    public function bookview()
    {
        $books = Book::all();
        return view('bookview',compact('books'));
    }

    public function update(Request $request)
    {
            $request->validate([
                    'id'=>'required|exists:books,id',
                    'title'=>'required|string|max:100',
                    'author'=>'required|string|max:50',
                    'isbn'=>'required|integer'

            ]);

             if ($request->hasFile('image')) {
       $file = $request->file('image');
       $filename = time() . '_' . $file->getClientOriginalName();
       $file->move(public_path('uploads'), $filename);
       $user->image = $filename;
             }
}
    




    }

