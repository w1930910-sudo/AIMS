<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class SettingController extends Controller
{
    public function index()
    {
        try {
            $setting = Setting::select('option_key', 'option_value')->get()->keyBy('option_key');
            return view('setting.index', compact('setting'));
        } catch (\Exception $e) {
            Log::error("SettingController : index", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            if ($request->has('low_stock_alert_limit')) {
                Setting::updateOrCreate(
                    ['option_key' => 'low_stock_alert_limit'],
                    ['option_value' => max(0, (int) $request->low_stock_alert_limit)]
                );
            }

            if ($request->client_id) {
                Setting::updateOrCreate(
                    ['option_key' => 'client_id'],
                    ['option_value' => $request->client_id]
                );
            }

            if ($request->client_secret) {
                Setting::updateOrCreate(
                    ['option_key' => 'client_secret'],
                    ['option_value' => $request->client_secret]
                );
            }

            if ($request->refresh_token) {
                Setting::updateOrCreate(
                    ['option_key' => 'refresh_token'],
                    ['option_value' => $request->refresh_token]
                );
            }

            if ($request->seller_id) {
                Setting::updateOrCreate(
                    ['option_key' => 'seller_id'],
                    ['option_value' => $request->seller_id]
                );
            }

            $uploadPath = public_path('image_bucket/Setting');

            // Make sure directory exists
            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }

            /**
             * Upload Company Logo
             */
            if ($request->hasFile('company_logo')) {

                $logoName = 'company_logo.png';
                $logoPath = $uploadPath . '/' . $logoName;

                // Delete old file if exists
                if (File::exists($logoPath)) {
                    File::delete($logoPath);
                }

                // Store new file
                $request->file('company_logo')->move($uploadPath, $logoName);

                // Save in DB
                Setting::updateOrCreate(
                    ['option_key' => 'company_logo'],
                    ['option_value' => $logoName]
                );
            }

            /**
             * Upload Company Logo Light
             */
            if ($request->hasFile('company_logo_light')) {

                $logoName = 'company_logo_light.png';
                $logoPath = $uploadPath . '/' . $logoName;

                // Delete old file if exists
                if (File::exists($logoPath)) {
                    File::delete($logoPath);
                }

                // Store new file
                $request->file('company_logo_light')->move($uploadPath, $logoName);

                // Save in DB
                Setting::updateOrCreate(
                    ['option_key' => 'company_logo_light'],
                    ['option_value' => $logoName]
                );
            }

            /**
             * Upload Company Favicon
             */
            if ($request->hasFile('company_favicon')) {

                $faviconName = 'company_favicon_logo.png';
                $faviconPath = $uploadPath . '/' . $faviconName;

                // Delete old file if exists
                if (File::exists($faviconPath)) {
                    File::delete($faviconPath);
                }

                // Store new file
                $request->file('company_favicon')->move($uploadPath, $faviconName);

                // Save in DB
                Setting::updateOrCreate(
                    ['option_key' => 'company_favicon'],
                    ['option_value' => $faviconName]
                );
            }
            return redirect()->route('setting.index')->with('success', 'Settings updated successfully.');
        } catch (\Exception $e) {
            Log::error("SettingController : store", ["Exception" => $e->getMessage()]);
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
