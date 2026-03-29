<!-- Side Navigation -->
<div id="sideNav" class="side-nav shadow bg-primary">
    <nav role="navigation" aria-label="Subject Navigation Menu">
        <ul class="nav flex-column">
            <li class="nav-item"><a href="/subjects/{{ $subject->id }}" class="nav-link text-white"><i class="fas fa-home"></i> Home</a></li>
            <li class="nav-item"><a href="{{ route('subjects.announcements.index', ['subject' => $subject->id]) }}" class="nav-link text-white"><i class="fas fa-bullhorn"></i> Announcements</a></li>
            <li class="nav-item"><a href="{{ route('people.index', ['subject' => $subject->id]) }}" class="nav-link text-white"><i class="fas fa-users"></i> People</a></li>
            <li class="nav-item"><a href="{{ route('subjects.tasks.index', ['subject' => $subject->id]) }}" class="nav-link text-white"><i class="fas fa-tasks"></i> Tasks</a></li>
            <li class="nav-item"><a href="{{ route('subjects.quizzes.index', ['subject' => $subject->id]) }}" class="nav-link text-white"><i class="fas fa-question-circle"></i> Quizzes</a></li>
            <li class="nav-item"><a href="{{ route('grades.index', ['subject' => $subject->id]) }}" class="nav-link text-white"><i class="fas fa-chart-bar"></i> Grades</a></li>
            <li class="nav-item"><a href="/subjects/{{ $subject->id }}/files" class="nav-link text-white"><i class="fas fa-file"></i> Files</a></li>
            <!-- <li class="nav-item"><a href="#" class="nav-link text-white"><i class="fas fa-book"></i> Syllabus</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-white"><i class="fas fa-certificate"></i> Badges</a></li> -->
        </ul>
        <!-- Separator Line -->
        <hr class="separator-line my-4" style="border-top: 2px solid #fff; width: 100%; margin: 0 auto;" />

        <!-- User profile section -->
        <div class="px-3">
            <div class="d-flex align-items-center justify-content-center">
                <div class="mr-3">
                    <i class="fas fa-user-circle fa-2x text-white"></i>
                </div>
                <div class="container user-profile">
                    <p class="text-white mb-0"><strong>{{ Auth::user()->name }}</strong></p>
                    <!-- Added space between username and logout icon -->
                    <a href="{{ route('logout') }}" class="text-white ml-2">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>
</div>

<style>
    /* styles.css */
    .side-nav {
        width: 250px;
        /* Adjust width as needed */
        background: #007bff;
        padding: 20px;
        transition: transform 0.3s ease;
        border-radius: 2px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border: 1px solid #000;
    }

    .nav-item {
        margin-bottom: 10px;
    }

    .nav-link {
        color: #fff;
        text-decoration: none;
        padding: 10px;
        border-radius: 10px;
        transition: background-color 0.3s ease;
    }

    .nav-link:hover {
        text-decoration: underline;
        background-color: rgba(255, 255, 255, 0.1);
        /* Added background color on hover */
    }

    /* Added a border between list items */
    .nav-item:not(:last-child) .nav-link {
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .side-nav.active {
        width: 0px;
        visibility: hidden;
    }

    .nav-link {
        color: #fff;
        text-decoration: none;
        border-radius: 10px;
    }

    .nav-link:hover {
        text-decoration: underline;
    }

    .nav-item:not(:last-child) .nav-link {
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .main-content {
        transition: margin-left 0.3s ease;
    }

    @media (max-width: 768px) {
        .side-nav {
            position: relative;
            /* Change to relative or remove if not needed */
            transform: none;
            z-index: 500;
        }

        .side-nav.active {
            transform: translateX(0);
        }

        .main-content {
            margin-left: 0;
        }

        .main-content.active {
            margin-left: 250px;
        }
    }

    .subject-header {
        font-size: 1.2em;
        /* Adjust the font size as needed */
        color: #000;
        /* Adjust the color as needed */
        margin-left: 15px;
        /* Adjust this value to increase/decrease space */
    }

    hr.separator-line {
        border-top: 2px solid #555;
        /* Adjust the color and style of the line as needed */
        margin-top: 0;
        margin-bottom: 15px;
        /* Adjust the bottom margin as needed */
    }

    .toggle-btn i {
        color: #000;
        /* Black color */
    }

    .toggle-btn {
        background-color: #fff;
        /* White background */
        color: #000;
        /* Black color */
    }
</style>