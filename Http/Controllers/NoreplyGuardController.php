<?php

namespace Modules\NoreplyGuard\Http\Controllers;

use App\Conversation;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\NoreplyGuard\Blocked;
use Modules\NoreplyGuard\Subjects;

class NoreplyGuardController extends Controller
{
    public function toggle(Request $request, $id)
    {
        $conversation = Conversation::findOrFail($id);
        if (!$request->user()->can('view', $conversation)) {
            abort(403);
        }

        $email = Blocked::primary($conversation);
        if ($email === null) {
            $request->session()->flash('flash_error_floating', __('noreplyguard::messages.no_address'));

            return redirect()->back();
        }

        if (Blocked::has($email)) {
            Blocked::remove($email);
            $request->session()->flash('flash_success_floating', __('noreplyguard::messages.removed', ['email' => $email]));
        } else {
            Blocked::add($email);
            $request->session()->flash('flash_success_floating', __('noreplyguard::messages.added', ['email' => $email]));
        }

        return redirect()->back();
    }

    public function add(Request $request)
    {
        $email = Blocked::add((string) $request->input('email', ''));
        if ($email === null) {
            $request->session()->flash('flash_error_floating', __('noreplyguard::messages.invalid'));
        } else {
            $request->session()->flash('flash_success_floating', __('noreplyguard::messages.added', ['email' => $email]));
        }

        return redirect()->route('settings', ['section' => 'noreplyguard']);
    }

    public function remove(Request $request)
    {
        $email = Blocked::normalize((string) $request->input('email', ''));
        if ($email !== null) {
            Blocked::remove($email);
            $request->session()->flash('flash_success_floating', __('noreplyguard::messages.removed', ['email' => $email]));
        }

        return redirect()->route('settings', ['section' => 'noreplyguard']);
    }

    public function addSubject(Request $request)
    {
        $pattern = Subjects::add((string) $request->input('pattern', ''));
        if ($pattern === null) {
            $request->session()->flash('flash_error_floating', __('noreplyguard::messages.invalid_pattern'));
        } else {
            $request->session()->flash('flash_success_floating', __('noreplyguard::messages.pattern_added'));
        }

        return redirect()->route('settings', ['section' => 'noreplyguard']);
    }

    public function removeSubject(Request $request)
    {
        Subjects::remove((string) $request->input('pattern', ''));
        $request->session()->flash('flash_success_floating', __('noreplyguard::messages.pattern_removed'));

        return redirect()->route('settings', ['section' => 'noreplyguard']);
    }
}
