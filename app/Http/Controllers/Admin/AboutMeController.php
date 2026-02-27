<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutMe;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutMeController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        $aboutMe = AboutMe::getSettings();
        
        return view('admin.aboutme', compact('settings', 'aboutMe'));
    }

    // About Me Info Methods
    public function updateAboutMeInfo(Request $request)
    {
        $request->validate([
            'page_header' => 'required|string|max:255',
            'page_description' => 'required|string',
            'seo_title' => 'required|string|max:255',
            'seo_meta_description' => 'required|string',
        ]);

        AboutMe::updateSettings($request->only([
            'page_header', 'page_description', 'seo_title', 'seo_meta_description'
        ]));

        return redirect()->back()->with('success', 'About Me Info updated successfully!');
    }

    // About Me Section Methods
    public function updateAboutMe(Request $request)
    {
        $request->validate([
            'head_title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['head_title', 'description']);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            $aboutMe = AboutMe::first();
            if ($aboutMe && $aboutMe->image) {
                Storage::disk('public')->delete($aboutMe->image);
            }

            $imagePath = $request->file('image')->store('aboutme', 'public');
            $data['image'] = $imagePath;
        }

        AboutMe::updateSettings($data);

        return redirect()->back()->with('success', 'About Me section updated successfully!');
    }

    // Education Methods
    public function updateEducationSettings(Request $request)
    {
        $request->validate([
            'education_heading' => 'required|string|max:255',
        ]);

        AboutMe::updateSettings($request->only(['education_heading']));

        return redirect()->back()->with('success', 'Education heading updated successfully!');
    }

    public function storeEducation(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'titlep' => 'required|string|max:255',
            'year' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $aboutMe = AboutMe::first();
        $educations = $aboutMe ? $aboutMe->educations : [];

        $educations[] = [
            'id' => uniqid(),
            'title' => $request->title,
            'titlep' => $request->titlep,
            'year' => $request->year,
            'description' => $request->description,
        ];

        AboutMe::updateSettings(['educations' => $educations]);

        return redirect()->back()->with('success', 'Education added successfully!');
    }



    public function updateEducation(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'titlep' => 'required|string|max:255',
            'year' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $aboutMe = AboutMe::first();
        if (!$aboutMe) {
            return redirect()->back()->with('error', 'Education not found!');
        }

        $educations = $aboutMe->educations ?? [];
        foreach ($educations as &$education) {
            if ($education['id'] === $id) {
                $education['title'] = $request->title;
                $education['titlep'] = $request->titlep;
                $education['year'] = $request->year;
                $education['description'] = $request->description;
                break;
            }
        }

        AboutMe::updateSettings(['educations' => $educations]);

        return redirect()->back()->with('success', 'Education updated successfully!');
    }

    public function deleteEducation($id)
    {
        $aboutMe = AboutMe::first();
        if (!$aboutMe) {
            return redirect()->back()->with('error', 'Education not found!');
        }

        $educations = $aboutMe->educations ?? [];
        $educations = array_filter($educations, function($education) use ($id) {
            return $education['id'] !== $id;
        });

        AboutMe::updateSettings(['educations' => array_values($educations)]);

        return redirect()->back()->with('success', 'Education deleted successfully!');
    }

    // Experience Methods
    public function updateExperienceSettings(Request $request)
    {
        $request->validate([
            'experience_heading' => 'required|string|max:255',
        ]);

        AboutMe::updateSettings($request->only(['experience_heading']));

        return redirect()->back()->with('success', 'Experience heading updated successfully!');
    }

    public function storeExperience(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'titlep' => 'required|string|max:255',
            'year' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $aboutMe = AboutMe::first();
        if (!$aboutMe) {
            $aboutMe = new AboutMe();
        }

        $experiences = $aboutMe->experiences ?? [];
        $experiences[] = [
            'id' => uniqid(),
            'title' => $request->title,
            'titlep' => $request->titlep,
            'year' => $request->year,
            'description' => $request->description,
        ];

        AboutMe::updateSettings(['experiences' => $experiences]);

        return redirect()->back()->with('success', 'Experience added successfully!');
    }



    public function updateExperience(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'titlep' => 'required|string|max:255',
            'year' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $aboutMe = AboutMe::first();
        if (!$aboutMe) {
            return redirect()->back()->with('error', 'Experience not found!');
        }

        $experiences = $aboutMe->experiences ?? [];
        foreach ($experiences as &$experience) {
            if ($experience['id'] === $id) {
                $experience['title'] = $request->title;
                $experience['titlep'] = $request->titlep;
                $experience['year'] = $request->year;
                $experience['description'] = $request->description;
                break;
            }
        }

        AboutMe::updateSettings(['experiences' => $experiences]);

        return redirect()->back()->with('success', 'Experience updated successfully!');
    }

    public function deleteExperience($id)
    {
        $aboutMe = AboutMe::first();
        if (!$aboutMe) {
            return redirect()->back()->with('error', 'Experience not found!');
        }

        $experiences = $aboutMe->experiences ?? [];
        $experiences = array_filter($experiences, function($experience) use ($id) {
            return $experience['id'] !== $id;
        });

        AboutMe::updateSettings(['experiences' => array_values($experiences)]);

        return redirect()->back()->with('success', 'Experience deleted successfully!');
    }

    // Skills Methods
    public function updateSkillSettings(Request $request)
    {
        $request->validate([
            'skill_heading' => 'required|string|max:255',
        ]);

        AboutMe::updateSettings($request->only(['skill_heading']));

        return redirect()->back()->with('success', 'Skill heading updated successfully!');
    }

    public function storeSkill(Request $request)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'progressbar' => 'required|integer|min:0|max:100',
        ]);

        $aboutMe = AboutMe::first();
        if (!$aboutMe) {
            $aboutMe = new AboutMe();
        }

        $skills = $aboutMe->skills ?? [];
        $skills[] = [
            'id' => uniqid(),
            'icon' => $request->icon,
            'title' => $request->title,
            'description' => $request->description,
            'progressbar' => $request->progressbar,
        ];

        AboutMe::updateSettings(['skills' => $skills]);

        return redirect()->back()->with('success', 'Skill added successfully!');
    }



    public function updateSkill(Request $request, $id)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'progressbar' => 'required|integer|min:0|max:100',
        ]);

        $aboutMe = AboutMe::first();
        if (!$aboutMe) {
            return redirect()->back()->with('error', 'Skill not found!');
        }

        $skills = $aboutMe->skills ?? [];
        foreach ($skills as &$skill) {
            if ($skill['id'] === $id) {
                $skill['icon'] = $request->icon;
                $skill['title'] = $request->title;
                $skill['description'] = $request->description;
                $skill['progressbar'] = $request->progressbar;
                break;
            }
        }

        AboutMe::updateSettings(['skills' => $skills]);

        return redirect()->back()->with('success', 'Skill updated successfully!');
    }

    public function deleteSkill($id)
    {
        $aboutMe = AboutMe::first();
        if (!$aboutMe) {
            return redirect()->back()->with('error', 'Skill not found!');
        }

        $skills = $aboutMe->skills ?? [];
        $skills = array_filter($skills, function($skill) use ($id) {
            return $skill['id'] !== $id;
        });

        AboutMe::updateSettings(['skills' => array_values($skills)]);

        return redirect()->back()->with('success', 'Skill deleted successfully!');
    }

    // Awards Methods
    public function updateAwardsSettings(Request $request)
    {
        $request->validate([
            'awards_heading' => 'required|string|max:255',
        ]);

        AboutMe::updateSettings($request->only(['awards_heading']));

        return redirect()->back()->with('success', 'Awards heading updated successfully!');
    }

    public function storeAward(Request $request)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'titlep' => 'required|string|max:255',
            'year' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $aboutMe = AboutMe::first();
        if (!$aboutMe) {
            $aboutMe = new AboutMe();
        }

        $awards = $aboutMe->awards ?? [];
        $awards[] = [
            'id' => uniqid(),
            'icon' => $request->icon,
            'title' => $request->title,
            'titlep' => $request->titlep,
            'year' => $request->year,
            'description' => $request->description,
        ];

        AboutMe::updateSettings(['awards' => $awards]);

        return redirect()->back()->with('success', 'Award added successfully!');
    }



    public function updateAward(Request $request, $id)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'titlep' => 'required|string|max:255',
            'year' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $aboutMe = AboutMe::first();
        if (!$aboutMe) {
            return redirect()->back()->with('error', 'Award not found!');
        }

        $awards = $aboutMe->awards ?? [];
        foreach ($awards as &$award) {
            if ($award['id'] === $id) {
                $award['icon'] = $request->icon;
                $award['title'] = $request->title;
                $award['titlep'] = $request->titlep;
                $award['year'] = $request->year;
                $award['description'] = $request->description;
                break;
            }
        }

        AboutMe::updateSettings(['awards' => $awards]);

        return redirect()->back()->with('success', 'Award updated successfully!');
    }

    public function deleteAward($id)
    {
        $aboutMe = AboutMe::first();
        if (!$aboutMe) {
            return redirect()->back()->with('error', 'Award not found!');
        }

        $awards = $aboutMe->awards ?? [];
        $awards = array_filter($awards, function($award) use ($id) {
            return $award['id'] !== $id;
        });

        AboutMe::updateSettings(['awards' => array_values($awards)]);

        return redirect()->back()->with('success', 'Award deleted successfully!');
    }
}
