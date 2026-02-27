<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutUsController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $aboutUs = AboutUs::getSettings();
        
        return view('admin.aboutus', compact('settings', 'aboutUs'));
    }

    // About Us Info Methods
    public function updateAboutUsInfo(Request $request)
    {
        $request->validate([
            'page_header' => 'nullable|string|max:255',
            'page_description' => 'nullable|string',
            'seo_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string|max:255',
        ]);

        AboutUs::updateSettings($request->only([
            'page_header', 'page_description', 'seo_title', 'seo_meta_description'
        ]));

        return redirect()->back()->with('success', 'About Us Info updated successfully!');
    }

    // About Company Methods
    public function updateAboutCompany(Request $request)
    {
        $request->validate([
            'company_title' => 'nullable|string|max:255',
            'company_description' => 'nullable|string',
            'company_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['company_title', 'company_description']);

        if ($request->hasFile('company_image')) {
            // Delete old image if exists
            $aboutUsData = AboutUs::getSettings();
            if (!empty($aboutUsData['company_image']) && Storage::disk('public')->exists($aboutUsData['company_image'])) {
                Storage::disk('public')->delete($aboutUsData['company_image']);
            }
            
            $data['company_image'] = $request->file('company_image')->store('about-company', 'public');
        }

        AboutUs::updateSettings($data);

        return redirect()->back()->with('success', 'About Company updated successfully!');
    }

    // About Card Methods
    public function storeAboutCard(Request $request)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $aboutUsData = AboutUs::getSettings();
        $aboutCards = $aboutUsData['about_cards'] ?? [];
        
        $aboutCards[] = [
            'id' => uniqid(),
            'icon' => $request->icon,
            'heading' => $request->heading,
            'description' => $request->description,
        ];

        AboutUs::updateSettings(['about_cards' => $aboutCards]);

        return redirect()->back()->with('success', 'About Card created successfully!');
    }

    public function updateAboutCard(Request $request, $id)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $aboutUsData = AboutUs::getSettings();
        $aboutCards = $aboutUsData['about_cards'] ?? [];
        
        foreach ($aboutCards as &$card) {
            if ($card['id'] == $id) {
                $card['icon'] = $request->icon;
                $card['heading'] = $request->heading;
                $card['description'] = $request->description;
                break;
            }
        }

        AboutUs::updateSettings(['about_cards' => $aboutCards]);

        return redirect()->back()->with('success', 'About Card updated successfully!');
    }

    public function deleteAboutCard($id)
    {
        $aboutUsData = AboutUs::getSettings();
        $aboutCards = $aboutUsData['about_cards'] ?? [];
        
        $aboutCards = array_filter($aboutCards, function($card) use ($id) {
            return $card['id'] != $id;
        });

        AboutUs::updateSettings(['about_cards' => array_values($aboutCards)]);

        return redirect()->back()->with('success', 'About Card deleted successfully!');
    }

    // Achievement Settings Method
    public function updateAchievementSettings(Request $request)
    {
        $request->validate([
            'achievement_heading' => 'nullable|string|max:255',
            'achievement_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['achievement_heading']);

        if ($request->hasFile('achievement_image')) {
            // Delete old image if exists
            $aboutUsData = AboutUs::getSettings();
            if (!empty($aboutUsData['achievement_image']) && Storage::disk('public')->exists($aboutUsData['achievement_image'])) {
                Storage::disk('public')->delete($aboutUsData['achievement_image']);
            }
            
            $data['achievement_image'] = $request->file('achievement_image')->store('achievements', 'public');
        }

        AboutUs::updateSettings($data);

        return redirect()->back()->with('success', 'Achievement settings updated successfully!');
    }

    // Achievement Methods
    public function storeAchievement(Request $request)
    {
        $request->validate([
            'number' => 'required|string|max:255',
            'title' => 'required|string|max:255',
        ]);

        $aboutUsData = AboutUs::getSettings();
        $achievements = $aboutUsData['achievements'] ?? [];
        
        $achievementData = [
            'id' => uniqid(),
            'number' => $request->number,
            'title' => $request->title,
        ];

        $achievements[] = $achievementData;
        AboutUs::updateSettings(['achievements' => $achievements]);

        return redirect()->back()->with('success', 'Achievement created successfully!');
    }

    public function updateAchievement(Request $request, $id)
    {
        $request->validate([
            'number' => 'required|string|max:255',
            'title' => 'required|string|max:255',
        ]);

        $aboutUsData = AboutUs::getSettings();
        $achievements = $aboutUsData['achievements'] ?? [];
        
        foreach ($achievements as &$achievement) {
            if ($achievement['id'] == $id) {
                $achievement['number'] = $request->number;
                $achievement['title'] = $request->title;
                break;
            }
        }

        AboutUs::updateSettings(['achievements' => $achievements]);

        return redirect()->back()->with('success', 'Achievement updated successfully!');
    }

    public function deleteAchievement($id)
    {
        $aboutUsData = AboutUs::getSettings();
        $achievements = $aboutUsData['achievements'] ?? [];
        
        foreach ($achievements as $key => $achievement) {
            if ($achievement['id'] == $id) {
                // Delete image if exists
                if (isset($achievement['image']) && Storage::disk('public')->exists($achievement['image'])) {
                    Storage::disk('public')->delete($achievement['image']);
                }
                unset($achievements[$key]);
                break;
            }
        }

        AboutUs::updateSettings(['achievements' => array_values($achievements)]);

        return redirect()->back()->with('success', 'Achievement deleted successfully!');
    }

    // Team Methods
    public function updateTeamSettings(Request $request)
    {
        $request->validate([
            'team_heading' => 'required|string|max:255',
        ]);

        $aboutUs = AboutUs::first();
        if (!$aboutUs) {
            $aboutUs = new AboutUs();
        }

        $aboutUs->team_heading = $request->team_heading;
        $aboutUs->save();

        return redirect()->back()->with('success', 'Team heading updated successfully!');
    }

    public function storeTeam(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'name' => 'required|string|max:255',
            'post' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $teams = AboutUs::getSettings()['teams'] ?? [];
        
        $imagePath = $request->file('image')->store('teams', 'public');
        
        $newTeam = [
            'id' => count($teams) + 1,
            'image' => $imagePath,
            'name' => $request->name,
            'post' => $request->post,
            'description' => $request->description,
        ];

        $teams[] = $newTeam;
        AboutUs::updateSettings(['teams' => $teams]);

        return redirect()->back()->with('success', 'Team member added successfully!');
    }

    public function updateTeam(Request $request, $id)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'name' => 'required|string|max:255',
            'post' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $aboutUsData = AboutUs::getSettings();
        $teams = $aboutUsData['teams'] ?? [];
        
        foreach ($teams as &$team) {
            if ($team['id'] == $id) {
                if ($request->hasFile('image')) {
                    // Delete old image if exists
                    if (isset($team['image']) && Storage::disk('public')->exists($team['image'])) {
                        Storage::disk('public')->delete($team['image']);
                    }
                    $team['image'] = $request->file('image')->store('teams', 'public');
                }
                
                $team['name'] = $request->name;
                $team['post'] = $request->post;
                $team['description'] = $request->description;
                break;
            }
        }

        AboutUs::updateSettings(['teams' => $teams]);

        return redirect()->back()->with('success', 'Team member updated successfully!');
    }

    public function deleteTeam($id)
    {
        $aboutUsData = AboutUs::getSettings();
        $teams = $aboutUsData['teams'] ?? [];
        
        foreach ($teams as $key => $team) {
            if ($team['id'] == $id) {
                // Delete image if exists
                if (isset($team['image']) && Storage::disk('public')->exists($team['image'])) {
                    Storage::disk('public')->delete($team['image']);
                }
                unset($teams[$key]);
                break;
            }
        }

        AboutUs::updateSettings(['teams' => array_values($teams)]);

        return redirect()->back()->with('success', 'Team member deleted successfully!');
    }

    // Our Journey Methods
    public function updateJourneySettings(Request $request)
    {
        $request->validate([
            'journey_heading' => 'required|string|max:255',
            'journeysubhed_description' => 'required|string',
        ]);

        $aboutUs = AboutUs::first();
        if (!$aboutUs) {
            $aboutUs = new AboutUs();
        }

        $aboutUs->journey_heading = $request->journey_heading;
        $aboutUs->journeysubhed_description = $request->journeysubhed_description;
        $aboutUs->save();

        return redirect()->back()->with('success', 'Journey heading and description updated successfully!');
    }

    public function storeJourney(Request $request)
    {
        return $this->storeOurJourney($request);
    }

    public function updateJourney(Request $request, $id)
    {
        return $this->updateOurJourney($request, $id);
    }

    public function deleteJourney($id)
    {
        return $this->deleteOurJourney($id);
    }

    public function storeOurJourney(Request $request)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'year' => 'required|string|max:255',
            'title1' => 'required|string|max:255',
            'title2' => 'required|string|max:255',
            'journey_description' => 'required|string',
        ]);

        $aboutUsData = AboutUs::getSettings();
        $journeys = $aboutUsData['journeys'] ?? [];
        
        $journeyData = [
            'id' => uniqid(),
            'icon' => $request->icon,
            'year' => $request->year,
            'title1' => $request->title1,
            'title2' => $request->title2,
            'journey_description' => $request->journey_description,
        ];

        $journeys[] = $journeyData;
        AboutUs::updateSettings(['journeys' => $journeys]);

        return redirect()->back()->with('success', 'Journey item created successfully!');
    }

    public function updateOurJourney(Request $request, $id)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'year' => 'required|string|max:255',
            'title1' => 'required|string|max:255',
            'title2' => 'required|string|max:255',
            'journey_description' => 'required|string',
        ]);

        $aboutUsData = AboutUs::getSettings();
        $journeys = $aboutUsData['journeys'] ?? [];
        
        foreach ($journeys as &$journey) {
            if ($journey['id'] == $id) {
                $journey['icon'] = $request->icon;
                $journey['year'] = $request->year;
                $journey['title1'] = $request->title1;
                $journey['title2'] = $request->title2;
                $journey['journey_description'] = $request->journey_description;
                break;
            }
        }

        AboutUs::updateSettings(['journeys' => $journeys]);

        return redirect()->back()->with('success', 'Journey item updated successfully!');
    }

    public function deleteOurJourney($id)
    {
        $aboutUsData = AboutUs::getSettings();
        $journeys = $aboutUsData['journeys'] ?? [];
        
        foreach ($journeys as $key => $journey) {
            if ($journey['id'] == $id) {
                unset($journeys[$key]);
                break;
            }
        }

        AboutUs::updateSettings(['journeys' => array_values($journeys)]);

        return redirect()->back()->with('success', 'Journey item deleted successfully!');
    }
}