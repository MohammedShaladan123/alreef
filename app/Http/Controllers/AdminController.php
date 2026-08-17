<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\SiteContent;
use App\Models\User;
use App\Services\PageContentEditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function login(): View
    {
        return view('admin.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);
        $email = config('admin.email');
        $admin = User::where('email', $email)->first();

        if (!hash_equals($email, $data['email']) || !$admin || !Hash::check($data['password'], $admin->password)) {
            return back()->withErrors(['email' => 'بيانات الدخول غير صحيحة.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put('admin_authenticated', true);
        return redirect()->route('admin.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    public function index(PageContentEditor $editor): View
    {
        $content = SiteContent::firstOrCreate([], [
            'html' => file_get_contents(resource_path('site/index.html')),
            'css' => file_get_contents(resource_path('site/style.css')),
            'javascript' => file_get_contents(resource_path('site/script.js')),
        ]);
        return view('admin.index', ['content' => $content, 'sections' => $editor->sections($content->html), 'mediaItems' => Media::latest()->get()]);
    }

    public function updateContent(Request $request, PageContentEditor $editor): RedirectResponse
    {
        $data = $request->validate([
            'fields' => ['required', 'array'],
            'fields.*' => ['nullable', 'string', 'max:10000'],
        ]);
        $content = SiteContent::firstOrFail();
        $content->update(['html' => $editor->update($content->html, $data['fields'])]);
        return back()->with('success', 'تم حفظ محتوى الموقع بنجاح.');
    }

    public function updateCredentials(Request $request): RedirectResponse
    {
        return back()->with('info', 'عدّل ADMIN_EMAIL وADMIN_PASSWORD_HASH في ملف .env لحماية بيانات الدخول على مستوى الخادم.');
    }

    public function upload(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'file', 'max:20480', 'mimes:jpg,jpeg,png,webp,gif,svg,mp4,webm,pdf']]);
        $file = $request->file('file');
        $path = $file->store('media', 'public');
        Media::create(['name' => $file->getClientOriginalName(), 'path' => $path, 'mime_type' => $file->getMimeType(), 'size' => $file->getSize()]);
        return back()->with('success', 'تم رفع الملف. انسخ رابطه واستخدمه داخل HTML.');
    }

    public function destroyMedia(Media $media): RedirectResponse
    {
        Storage::disk('public')->delete($media->path);
        $media->delete();
        return back()->with('success', 'تم حذف الملف.');
    }
}
