<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Services\ImageOptimizationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BackendSliderController extends Controller
{
    public function __construct(
        protected ImageOptimizationService $imageService
    ) {}

    public function index()
    {
        $sliders = Slider::orderBy('sort_order')->orderByDesc('id')->get();

        return view('backend.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('backend.sliders.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->imageService->optimizeAndStore(
                $request->file('image'),
                'sliders',
                'banner',
                fieldKey: 'image'
            );
        }

        if ($request->hasFile('mobile_image')) {
            $data['mobile_image_path'] = $this->imageService->optimizeAndStore(
                $request->file('mobile_image'),
                'sliders',
                'banner',
                fieldKey: 'mobile_image'
            );
        }

        $data['is_active'] = $request->boolean('is_active', true);

        Slider::create($data);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider created successfully.');
    }

    public function show(Slider $slider)
    {
        return redirect()->route('admin.sliders.edit', $slider);
    }

    public function edit(Slider $slider)
    {
        return view('backend.sliders.edit', compact('slider'));
    }

    public function update(Request $request, Slider $slider)
    {
        $data = $this->validateData($request);
        $oldImage = $slider->image_path;
        $oldMobileImage = $slider->mobile_image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->imageService->optimizeAndStore(
                $request->file('image'),
                'sliders',
                'banner',
                fieldKey: 'image'
            );
        }

        if ($request->hasFile('mobile_image')) {
            $data['mobile_image_path'] = $this->imageService->optimizeAndStore(
                $request->file('mobile_image'),
                'sliders',
                'banner',
                fieldKey: 'mobile_image'
            );
        }

        $data['is_active'] = $request->boolean('is_active', false);

        $slider->update($data);

        // Only delete the previous image after successful database update
        if ($request->hasFile('image') && ! empty($oldImage) && $oldImage !== ($data['image_path'] ?? null)) {
            $this->imageService->deleteIfUnused($oldImage, function ($path) use ($slider) {
                return Slider::where('image_path', $path)->where('id', '!=', $slider->id)->exists();
            });
        }

        if ($request->hasFile('mobile_image') && ! empty($oldMobileImage) && $oldMobileImage !== ($data['mobile_image_path'] ?? null)) {
            $this->imageService->deleteIfUnused($oldMobileImage, function ($path) use ($slider) {
                return Slider::where('mobile_image_path', $path)->where('id', '!=', $slider->id)->exists();
            });
        }

        return redirect()->route('admin.sliders.index')->with('success', 'Slider updated successfully.');
    }

    public function destroy(Slider $slider)
    {
        $oldImage = $slider->image_path;
        $oldMobileImage = $slider->mobile_image_path;

        $slider->delete();

        if (! empty($oldImage)) {
            $this->imageService->deleteIfUnused($oldImage, function ($path) {
                return Slider::where('image_path', $path)->exists();
            });
        }

        if (! empty($oldMobileImage)) {
            $this->imageService->deleteIfUnused($oldMobileImage, function ($path) {
                return Slider::where('mobile_image_path', $path)->exists();
            });
        }

        return redirect()->route('admin.sliders.index')->with('success', 'Slider deleted successfully.');
    }

    public function reorder(Request $request)
    {
        $data = $request->validate([
            'ordered_ids' => 'required|array|min:1',
            'ordered_ids.*' => 'required|integer|exists:sliders,id',
        ]);

        $orderedIds = array_values(array_unique($data['ordered_ids']));

        DB::transaction(function () use ($orderedIds): void {
            foreach ($orderedIds as $index => $id) {
                Slider::whereKey($id)->update([
                    'sort_order' => $index,
                ]);
            }
        });

        return response()->json([
            'message' => 'Slider order updated successfully.',
        ]);
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'subheading' => 'nullable|string|max:500',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'mobile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'nullable|boolean',
        ]);
    }
}
