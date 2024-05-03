<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Ixudra\Curl\Facades\Curl;
use App\Http\Requests\AuthRequest;
use App\Http\Requests\UserRequest;
use App\Http\Controllers\Controller;
use App\Mail\AccountCreatedMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function index()
    {
        // $users = User::all();
        $users = User::with('role')->get();

        // dd($users);
        return view('auth.user-list', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('auth.admin-user-create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */


    public function store(AuthRequest $request)
    {

        $password = $request->input('password');

        $user = new  User;
        $user->fill($request->all());
        $user->password = bcrypt($password);
        $user->role_id = Role::ADMIN;
        $user->auth_type = 'email_password';
        $user->save();

        Mail::to($user->email)->send(new AccountCreatedMail($user, $password));

        return redirect()->route('users')->with('success', 'Account Successfully Created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    public function show()
    {
        $user = Auth::user();

        return view('profile.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    public function edit($id)
    {
        $user = User::findOrFail($id);

        // $states = Curl::to(env('COUNTRY_API').'/states')
        // ->allowRedirect()
        // ->withData(['country' => 'Philippines'])
        // ->asJson()
        // ->post();

        //  $cities = Curl::to(env('COUNTRY_API').'/state/cities')
        // ->allowRedirect()
        // ->withData([
        //     'country' => 'Philippines',
        //     'state' => $user->province
        //     ])
        // ->asJson()
        // ->post();

        // dd($cities);

        return view('profile.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    public function update(UserRequest $request, $id)
    {
        $user = User::findOrFail($id);


        // if ($request->hasFile('image')) {
        //     $image = Helper::upload_image($request->file('image'), "upload/user");
        //     $user->path = $image['path'];
        //     $user->directory = $image['directory'];
        //     $user->filename = $image['filename'];
        //     $user->save();
        // }



        $user->update([
            // 'password' => $user->password,
            // 'email'=> $user->email,
            'firstname' => $request->input('firstname'),
            'middlename' => $request->input('middlename'),
            'lastname' => $request->input('lastname'),
            'province' => $request->input('province'),
            'city' => $request->input('city')
        ]);

        // dd($request);

        return redirect()->route('profile.edit', ['id' => $user->id])->with('success', 'Profile updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function destroy($id)
    {
        // Delete the user and its associated tags
        $user = user::findOrFail($id);
        $user->delete();

        // Return a success message
        return redirect()->route('users')->with('success', 'The user has been  deleted!');
        // return response(['message' => 'Deleted Successfully']);
        //
    }
}
