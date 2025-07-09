<?php

namespace App\Http\Controllers;

use App\Models\primeminister;

use App\Models\Country;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource 
     */
   
public function index()
{
    $countries = Country::with('primeMinister')->orderBy('created_at', 'asc')->get();
                        
                       

    return view('country.index', compact('countries'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('country.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
         $request->validate([

         'cname' => 'required|string|max:255',
        'population' => 'required|integer|min:1|max:1000000000',
        'capital' => 'required|string|max:255',
        'pname' => 'required|string|max:255',
        'age' => 'required|integer|min:25|max:85',

        ]);
      
         // for create the data-  
        
        $country =  Country::create([
            'cname'=>$request->cname,
            'population'=>$request->population,
            'capital'=>$request->capital
        ]);
        $primeminister=primeminister::create([
            'pname' => $request->pname,
            'age' => $request->age,
            'country_id' => $country->id,
        ]);
        
        return redirect()->route('country.index')->with('success', 'Country created!');
       
    }
            
           



    

    /**
     * Display the specified resource.
     */
    public function show(Country $country)
    {
    
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit($id)
{
    $country = Country::with('primeMinister')->findOrFail($id);
    return view('country.edit', compact('country'));
}
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'cname' => 'required|string|max:255',
        'population' => 'required|integer|min:1|max:1000000000',
        'capital' => 'required|string|max:255',
        'pname' => 'required|string|max:255',
        'age' => 'required|integer|min:25|max:100',
    ]);

    // Find the country
    $country = Country::findOrFail($id);
    
    // Update country details
    $country->update([
        'cname' => $request->cname,
        'population' => $request->population,
        'capital' => $request->capital,
    ]);   

    
    $primeMinister = $country->primeMinister;        // uses the relation

    // Update PM when is exists
    if ($primeMinister) {
        $primeMinister->update([
            'pname' => $request->pname,
            'age' => $request->age,
        ]);
    }

    return redirect()->route('country.index')->with('success', 'Country updated successfully!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Country $country)
    {
         {
        if ($country->primeMinister) {
            $country->primeMinister->delete();
        }

        $country->delete();

        return redirect()->route('country.index')->with('success', 'Country deleted');
    }
}
    }

