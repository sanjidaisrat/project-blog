<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Blog Website</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Italiana&family=Italianno&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/styles/style.css">
</head>

<body>
    <header id="blog-header">
        <figure class="logo-figure">
            <i class="fab fa-autoprefixer logo"></i>
        </figure>
        <button id="themeToggle">Toggle Theme</button>
        <nav aria-level="Main Menu">
            <ul role="menubar" aria-label="Main Menu">
                <li role="none"><a href="#blog-banner-section" class="nav-link" role="menuitem">Home</a></li>
                <li role="none"><a href="#blog-about" class="nav-link" role="menuitem">About</a></li>
                <li role="none"><a href="#archives" class="nav-link" role="menuitem">Archives</a></li>
                <li role="none"><a href="#blog-posts" class="nav-link" role="menuitem">Blog Posts</a></li>
                <li role="none"><a href="#contact-section" class="nav-link" role="menuitem">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <!-- Banner Section -->
        <section id="blog-banner-section">
            <article>
                <h1 class="banner-heading">Web Development</h1>
                <p class="banner-description text-justify">
                    Web development is the process of creating websites using frontend technologies like HTML, CSS, JavaScript, and backend technologies like PHP, Node.js, or Python.
                </p>
            </article>
            <aside>
                <img src="images/radowan-nakif-rehan-cYyqhdbJ9TI-unsplash.jpg" alt="cover photo" class="banner-image">
            </aside>
        </section>

        <!-- About Section -->
        <section id="blog-about" class="section-center">
            <h2 class="section-heading text-white">About Me</h2>
            <div class="card-container">
                <div class="card">
                    <h3 class="card-header">Skills</h3>
                    <p class="card-description">I have learned HTML, CSS, JavaScript, PHP, Node.js, and responsive web design to create functional websites.</p>
                    <button class="card-btn btn">Read More</button>
                </div>
                <div class="card">
                    <h3 class="card-header">Education</h3>
                    <p class="card-description">Studied web development through courses and hands-on practice to build real-world applications.</p>
                    <button class="card-btn btn">Read More</button>
                </div>
                <div class="card">
                    <h3 class="card-header">Projects</h3>
                    <p class="card-description">Completed projects and portfolios to showcase skills and demonstrate practical experience.</p>
                    <button class="card-btn btn">Read More</button>
                </div>
            </div>
        </section>

        <!-- Archives Section -->
        <section id="archives">
            <h2 class="section-heading">Archives</h2>
            <div class="archives-container">
                <ul class="archives-container-lists">
                    <li class="archives-container-list"><img src="images/blog.jpg" alt="image1" class="archives-img"></li>
                    <li class="archives-container-list"><img src="images/blog2.jpg" alt="image2" class="archives-img"></li>
                    <li class="archives-container-list"><img src="images/blog3.jpg" alt="image3" class="archives-img"></li>
                </ul>
            </div>
        </section>

        <!-- Blog Section with PHP -->
        <section id="blog-posts" class="section-center">
            <h2 class="section-heading blog-posts-heading">Blog Posts</h2>

            <?php
            $blogs = [
                ["title" => "Web Development Basics", "sub" => "Frontend & Backend", "desc" => "Learn to build responsive websites using HTML, CSS, and JavaScript.", "img" => "images/blog.jpg"],
                ["title" => "Backend Development & Databases", "sub" => "Server-Side Logic", "desc" => "Manage servers and databases using PHP, Node.js, or Python.", "img" => "images/blog2.jpg"],
                ["title" => "Projects & Portfolio Building", "sub" => "Showcase Your Work", "desc" => "Apply your skills through real projects and build a strong portfolio.", "img" => "images/blog3.jpg"],
            ];

            foreach ($blogs as $blog) {
                echo '<div class="blog-post">';
                echo '<aside class="blog-post-aside"><img src="'.$blog["img"].'" class="aside-img"></aside>';
                echo '<article class="blog-content">';
                echo '<h2 class="blog-heading">'.$blog["title"].'</h2>';
                echo '<h3 class="blog-sub-heading">'.$blog["sub"].'</h3>';
                echo '<p class="blog-description">'.$blog["desc"].'</p>';
                echo '<button class="btn blog-btn">Learn More</button>';
                echo '</article>';
                echo '</div>';
            }
            ?>
        </section>

        <!-- Contact Section -->
        <section id="contact-section" class="section-center">
            <h2 class="section-heading blog-posts-heading text-white">Contact Me</h2>
            <form id="contact-form">
                <div class="form-control">
                    <label for="name">Name</label>
                    <input type="text" id="name" required>
                </div>
                <div class="form-control">
                    <label for="email">Email</label>
                    <input type="email" id="email" required>
                </div>
                <div class="form-control">
                    <label for="message">Message</label>
                    <textarea id="message" required></textarea>
                </div>
                <div class="form-control form-btn-field">
                    <button type="submit" class="btn contact-btn">Submit</button>
                </div>
            </form>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <p class="copyright-text">&copy; 2025 Your Name. All rights reserved.</p>
        <p id="clock"></p>
        <nav>
            <ul id="menubar2">
                <li><a href="#"><i class="fab fa-facebook footer-icon"></i></a></li>
                <li><a href="#"><i class="fab fa-youtube footer-icon"></i></a></li>
                <li><a href="#"><i class="fab fa-github footer-icon"></i></a></li>
                <li><a href="#"><i class="fab fa-linkedin footer-icon"></i></a></li>
            </ul>
        </nav>
    </footer>

    <!-- JavaScript -->
    <script>
        setInterval(() => {
            document.getElementById("clock").textContent = new Date().toLocaleTimeString();
        }, 1000);

        const toggle = document.getElementById("themeToggle");
        toggle.addEventListener("click", () => {
            document.body.classList.toggle("dark-mode");
        });
    </script>
</body>
</html>
