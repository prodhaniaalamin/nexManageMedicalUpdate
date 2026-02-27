<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $services = Service::getServiceData();
        return view('admin.services', compact('settings', 'services'));
    }

    public function updatePageInfo(Request $request)
    {
        $request->validate([
            'page_header' => 'nullable|string|max:255',
            'page_description' => 'nullable|string',
            'seo_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string|max:500',
        ]);

        Service::updateServiceData($request->only([
            'page_header',
            'page_description',
            'seo_title',
            'seo_meta_description'
        ]));

        return redirect()->back()->with('success', 'Service page info updated successfully!');
    }

    public function updateServicesSection(Request $request)
    {
        $request->validate([
            'services_heading' => 'nullable|string|max:255',
            'services_head_title' => 'nullable|string|max:255',
        ]);

        Service::updateServiceData($request->only([
            'services_heading',
            'services_head_title'
        ]));

        return redirect()->back()->with('success', 'Services section updated successfully!');
    }

    public function storeService(Request $request)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $service = Service::first();
        if (!$service) {
            $service = new Service();
        }

        $servicesData = $service->services_data ?? [];
        
        $newService = [
            'id' => uniqid(),
            'icon' => $request->icon,
            'title' => $request->title,
            'description' => $request->description,
        ];

        $servicesData[] = $newService;
        
        Service::updateServiceData(['services_data' => $servicesData]);

        return redirect()->back()->with('success', 'Service added successfully!');
    }

    public function updateService(Request $request, $id)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $service = Service::first();
        if (!$service) {
            return redirect()->back()->with('error', 'Service not found!');
        }

        $servicesData = $service->services_data ?? [];
        
        foreach ($servicesData as &$serviceItem) {
            if ($serviceItem['id'] === $id) {
                $serviceItem['icon'] = $request->icon;
                $serviceItem['title'] = $request->title;
                $serviceItem['description'] = $request->description;
                break;
            }
        }

        Service::updateServiceData(['services_data' => $servicesData]);

        return redirect()->back()->with('success', 'Service updated successfully!');
    }

    public function deleteService($id)
    {
        $service = Service::first();
        if (!$service) {
            return redirect()->back()->with('error', 'Service not found!');
        }

        $servicesData = $service->services_data ?? [];
        $servicesData = array_filter($servicesData, function($item) use ($id) {
            return $item['id'] !== $id;
        });

        Service::updateServiceData(['services_data' => array_values($servicesData)]);

        return redirect()->back()->with('success', 'Service deleted successfully!');
    }

    public function updateProcessSection(Request $request)
    {
        $request->validate([
            'process_heading' => 'nullable|string|max:255',
            'process_head_title' => 'nullable|string|max:255',
        ]);

        Service::updateServiceData($request->only([
            'process_heading',
            'process_head_title'
        ]));

        return redirect()->back()->with('success', 'Process section updated successfully!');
    }

    public function storeProcess(Request $request)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $service = Service::first();
        if (!$service) {
            $service = new Service();
        }

        $processData = $service->process_data ?? [];
        
        $newProcess = [
            'id' => uniqid(),
            'icon' => $request->icon,
            'title' => $request->title,
            'description' => $request->description,
        ];

        $processData[] = $newProcess;
        
        Service::updateServiceData(['process_data' => $processData]);

        return redirect()->back()->with('success', 'Process added successfully!');
    }

    public function updateProcess(Request $request, $id)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $service = Service::first();
        if (!$service) {
            return redirect()->back()->with('error', 'Service not found!');
        }

        $processData = $service->process_data ?? [];
        
        foreach ($processData as &$processItem) {
            if ($processItem['id'] === $id) {
                $processItem['icon'] = $request->icon;
                $processItem['title'] = $request->title;
                $processItem['description'] = $request->description;
                break;
            }
        }

        Service::updateServiceData(['process_data' => $processData]);

        return redirect()->back()->with('success', 'Process updated successfully!');
    }

    public function deleteProcess($id)
    {
        $service = Service::first();
        if (!$service) {
            return redirect()->back()->with('error', 'Service not found!');
        }

        $processData = $service->process_data ?? [];
        $processData = array_filter($processData, function($item) use ($id) {
            return $item['id'] !== $id;
        });

        Service::updateServiceData(['process_data' => array_values($processData)]);

        return redirect()->back()->with('success', 'Process deleted successfully!');
    }
}