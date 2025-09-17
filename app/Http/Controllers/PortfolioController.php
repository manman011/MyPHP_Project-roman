<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller

{

    public function index()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'romanRamos',

            'title' => 'Full Stack Web Developer',

            'email' => 'john.doe@example.com',

            'phone' => '+639074562134',

            'location' => 'PH, Manila',

            'bio' => 'Passionate web developer with 5+ years of experience...',

            'profile_image' => './image/romanRamos.jpg',

            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],

            'projects' => [], // Project data

            'experience' => [], // Experience data

            'education' => [], // Education data

            'social_links' => [] // Social media links

        ];

        return view('portfolio.index', compact('portfolio'));

    }
    public function about()
    {
        $about = [
            'name' =>'Roman Ramos',

            'title' => 'jakolero',

            'email' => 'your.email@example.com',

            'phone' => 'Your Phone Number',

            'location' => 'Your City, Country',

            'bio' => 'Write your bio here...',
        ];
        return view('portfolio.about', compact('about'));
    }

    // public function project(){
    //     $project = [
    //         'title' => 'Your Project Name',

    //         'description' => 'Description of what this project does',

    //         'image' => '/images/project1.jpg',

    //         'technologies' => ['Laravel', 'Vue.js', 'MySQL'],

    //         'demo_url' => 'https://your-project-demo.com',

    //         'github_url' => 'https://github.com/yourusername/project'
    //     ];
    //     return view('portfolio.projects', compact('projects '));
    // }
}
