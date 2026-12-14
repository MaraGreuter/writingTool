<?php

namespace App\Http\Controllers;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Character;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;

use App\Models\Field;
class CharacterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //get characters
        $characters = Character::where('user_id', auth()->id())->get();
        return view('character.index', compact('characters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fields = Field::all();

        return view ('character.create', compact('fields'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'name'=> 'string|required',
            'info'=> 'nullable'

        ]);

        json_decode($validated['info'], true);
        try{
            if($request->hasFile('image')){
                $request->validate([
                    'image'=> 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
                ]);
                $validated['image'] = $request->file('image')->store('images', 'public');

            }
            $character = $request->user()->character()->create($validated);
            return redirect()->route('character.index')->with('success', 'Personage aangemaakt');

        }
        catch(\Exception $e){
            return redirect()->back()->with('error', 'er is iets fout gegaan met het aanmaken');

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $character = Character::findOrFail($id);

        $info =$character->info;
        $decodedInfo = json_decode($info, true);
        $info = $decodedInfo;
        //kijkt of het een array is of niet
        $info = is_array($info) ? $info : [];
        return view('character.show', compact('character', 'info'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $fields = Field::all();
        $character = Character::findOrFail($id);
        $info =$character->info;
        $decodedInfo = json_decode($info, true);
        $info = $decodedInfo;
        //kijkt of het een array is of niet
        $info = is_array($info) ? $info : [];

       // return view('character.edit', compact('character', 'fields'));
        return view('character.edit', compact('character', 'fields', 'info'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        try{
            $character = Character::findOrFail($id);
            $validated = $request->validate([
                'name'=> 'string|required',
                'image'=> 'nullable|image',
                'info'=> 'nullable'

            ]);
            if($request->hasFile('image')){
                if($character->image){
                    Storage::disk('public')->delete($character->image);
                }
                $validated['image'] = $request->file('image')->store('images', 'public');

            }

            json_decode($validated['info'], true);
            $character->update($validated);
            return redirect()->back()->with('success', 'Personage aangepast');

        }
        catch(\Exception $e){

            return redirect()->back()->with('error', 'Er is iets fout gegaan met het aanpassen', $e);

        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try
        {
            $character = Character::findOrFail($id);
            if($character->image){
                Storage::disk('public')->delete($character->image);
            }
            $character->delete();
            return redirect()->route('character.index')->with('success', 'Personage verwijderd!');


        }catch(\Exception $e)
        {
            return redirect()->back()->with('error', 'er is iets fout gegaan met het verwijderen!');
        }

    }
}
