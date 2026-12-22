<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use App\Services\ThemeManager;
use Illuminate\Http\Request;

class AppearanceAdminController extends Controller
{
    protected ThemeManager $themeManager;

    public function __construct(ThemeManager $themeManager)
    {
        $this->themeManager = $themeManager;
    }

    /**
     * List all installed themes
     */
    public function index()
    {
        $themes = Theme::all();
        $activeTheme = setting('active_theme', 'default');

        return response()->json([
            'success' => true,
            'active_theme' => $activeTheme,
            'data' => $themes,
        ]);
    }

    /**
     * Activate a theme
     */
    public function activate(Request $request, string $slug)
    {
        if (! $request->user()?->hasPermission('themes.manage')) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Missing required permission: themes.manage.',
            ], 403);
        }

        try {
            $this->themeManager->activate($slug);

            return response()->json([
                'success' => true,
                'message' => "Theme [{$slug}] activated successfully.",
                'active_theme' => setting('active_theme'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to activate theme: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload and install a new theme zip (up to 100MB)
     */
    public function upload(Request $request)
    {
        if (! $request->user()?->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only Super Admins can upload theme packages.',
            ], 403);
        }

        $request->validate([
            'theme_zip' => ['required', 'file', 'mimes:zip', 'extensions:zip', 'max:102400'], // 100MB
        ]);

        try {
            $path = $request->file('theme_zip')->getRealPath();
            $theme = $this->themeManager->install($path);

            return response()->json([
                'success' => true,
                'message' => "Theme '{$theme->name}' installed successfully.",
                'data' => $theme,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to install theme: '.$e->getMessage(),
            ], 500);
        }
    }
}
