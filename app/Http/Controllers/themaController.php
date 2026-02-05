<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class themaController extends Controller
{
    public function save(Request $request)
    {
        return response()->json(['data' => $request->all()]);
        // $request->validate([
        //     'type' => 'required',
        //     'color' => 'nullable|string'
        // ]);

        // $user = Auth::user();

        // switch ($request->type) {
        //     case 'logo':
        //         $user->logo_header_color = $request->color;
        //         break;
        //     case 'topbar':
        //         $user->topbar_color = $request->color;
        //         break;
        //     case 'sidebar':
        //         $user->sidebar_color = $request->color;
        //         break;
        //     case 'body':
        //         $user->body_bg = $request->color;
        //         break;
        // }

        // $user->save();

        // return response()->json(['status' => 'ok']);
    }
}
