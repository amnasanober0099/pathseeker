<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'PathSeeker'; ?></title>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    

  <link rel="stylesheet" type="text/css" href="../assets/css/assets.css">
    <link rel="stylesheet" type="text/css" href="../assets/css/typography.css">
    <link rel="stylesheet" type="text/css" href="../assets/css/shortcodes/shortcodes.css">
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <link class="skin" rel="stylesheet" type="text/css" href="../assets/css/color/color-1.css">

    <style>
        /* 🔹 Autocomplete Box Styling */
        .autocomplete-suggestions {
            position: absolute;
            background: #fff;
            border: 1px solid #ddd;
            width: 100%;
            max-height: 250px;
            overflow-y: auto;
            z-index: 9999;
            border-radius: 6px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .suggestion-item {
            padding: 10px 15px;
            cursor: pointer;
            transition: background 0.2s;
            border-bottom: 1px solid #f0f0f0;
        }

        .suggestion-item:last-child {
            border-bottom: none;
        }

        .suggestion-item:hover {
            background: #f3f3ff;
            color: #6a11cb;
        }

        .suggestion-item small {
            color: #888;
            font-size: 0.8em;
            margin-left: 5px;
        }

        /* 🔹 Navbar Links */
        .menu-links .nav>li>a {
            transition: color 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .menu-links .nav>li>a i {
            color: #4c1864;
            font-size: 0.95rem;
        }

        .menu-links .nav>li>a:hover {
            color: #6a1b9a;
            text-decoration: underline;
            text-decoration-color: #6a1b9a;
            text-underline-offset: 4px;
        }

        /* 🔹 Dropdown */
        .sub-menu {
            border-radius: 6px;
            overflow: hidden;
        }

        .sub-menu li a {
            display: flex;
            align-items: center;
            transition: 0.3s;
            text-decoration: none;
        }

        .sub-menu li a i {
            margin-right: 8px;
            color: #6a1b9a;
        }

        .sub-menu li a:hover {
            background: #f8f9fa;
            color: #6a1b9a !important;
            text-decoration: underline;
            text-decoration-color: #6a1b9a;
            text-underline-offset: 4px;
        }
    </style>
</head>

<body id="bg">
    <div class="page-wraper">

        <header class="header rs-nav">
            <div class="top-bar">
                <div class="container">
                    <div class="row d-flex justify-content-between">
                        <div class="topbar-right">
                            <ul>
                                <?php if (isset($_SESSION['user_id'])) : ?>
                                    <li><a href="dashboard.php">My Dashboard</a></li>
                                    <li><a href="logout.php">Logout</a></li>
                                <?php else : ?>
                                    <li><a href="login.php">Login</a></li>
                                    <li><a href="register.php">Register</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sticky-header navbar-expand-lg">
                <div class="menu-bar clearfix">
                    <div class="container clearfix">
                        <div class="menu-logo">
                            <a href="index.php"><img src="../assets/images/logofinal.png" alt="PathSeeker"></a>
                        </div>
                        <button class="navbar-toggler collapsed menuicon" type="button" data-toggle="collapse" data-target="#menuDropdown">
                            <span></span><span></span><span></span>
                        </button>
                        <div class="secondary-menu">
                            <div class="secondary-inner">
                                <ul>
                                    <li class="search-btn">
                                        <button id="quik-search-btn" type="button" class="btn-link"><i class="fa fa-search"></i></button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="nav-search-bar">
                            <form action="search_results.php" method="GET" style="position:relative;">
                                <input name="q" type="text" class="form-control" placeholder="Type to search..." autocomplete="off">
                                <span><i class="ti-search"></i></span>
                                <div class="autocomplete-suggestions"></div>
                            </form>
                            <span id="search-remove"><i class="ti-close"></i></span>
                        </div>
                        <!-- <div class="menu-links navbar-collapse collapse" id="menuDropdown">
                            <ul class="nav navbar-nav">
                                <li><a href="index.php">Home</a></li>
                                <li><a href="careers.php">Careers</a></li>
                                <li><a href="quiz.php">Quiz</a></li>
                                <li><a href="multimedia.php">Multimedia</a></li>
                                <li><a href="resources.php">Resources</a></li>
                                <li><a href="success_stories.php">Success Stories</a></li>
                             <?php //if (isset($_SESSION['user_id'])) : 
                                ?>
                                    <li class="nav-dashboard"><a href="javascript:;">My Account <i class="fa fa-chevron-down"></i></a>
                                        <ul class="sub-menu">
                                            <li><a href="dashboard.php">Dashboard</a></li>
                                            <li><a href="profile.php">My Profile</a></li>
                                            <li><a href="my_bookmarks.php">My Bookmarks</a></li>
                                           
                                        </ul>
                                    </li>
                                <?php //endif; 
                                ?>
                            </ul>
                        </div> -->
                        <!-- Navbar Links -->
                        <div class="menu-links navbar-collapse collapse" id="menuDropdown">
                            <ul class="nav navbar-nav">
                                <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
                                <li><a href="careers.php"><i class="fa fa-briefcase"></i> Careers</a></li>
                                <li><a href="quiz.php"><i class="fa fa-question-circle"></i> Quiz</a></li>
                                <li><a href="multimedia.php"><i class="fa fa-video"></i> Multimedia</a></li>
                                <li><a href="resources.php"><i class="fa fa-book"></i> Resources</a></li>
                                <li><a href="success_stories.php"><i class="fa fa-star"></i> Success Stories</a></li>
                                <?php if (isset($_SESSION['user_id'])) : ?>
                                    <li class="nav-dashboard"><a href="javascript:;"><i class="fa fa-user-circle"></i> My Account <i class="fa fa-chevron-down"></i></a>
                                        <ul class="sub-menu">
                                            <li><a href="dashboard.php"><i class="fa fa-chart-line"></i> Dashboard</a></li>
                                            <li><a href="profile.php"><i class="fa fa-id-card"></i> My Profile</a></li>
                                            <li><a href="my_bookmarks.php"><i class="fa fa-bookmark"></i> My Bookmarks</a></li>

                                        </ul>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <div class="page-content bg-white">

            <!-- 🔹 Autocomplete Script -->
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const searchInput = document.querySelector(".nav-search-bar input[name='q']");
                    const suggestionBox = document.querySelector(".autocomplete-suggestions");

                    searchInput.addEventListener("keyup", function() {
                        let query = this.value.trim();
                        if (query.length < 2) {
                            suggestionBox.innerHTML = "";
                            return;
                        }

                        fetch("api_autocomplete.php?term=" + encodeURIComponent(query))
                            .then(res => res.json())
                            .then(data => {
                                suggestionBox.innerHTML = "";
                                data.forEach(item => {
                                    const div = document.createElement("div");
                                    div.className = "suggestion-item";
                                    div.innerHTML = `<strong>${item.label}</strong> <small>${item.type}</small>`;
                                    div.onclick = () => {
                                        window.location.href = item.url;
                                    };
                                    suggestionBox.appendChild(div);
                                });
                            });
                    });

                    document.addEventListener("click", function(e) {
                        if (!searchInput.contains(e.target)) {
                            suggestionBox.innerHTML = "";
                        }
                    });
                });
            </script>