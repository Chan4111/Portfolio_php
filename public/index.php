<?php
include '../db.php';

$about_query = mysqli_query($conn, "SELECT * FROM about LIMIT 1");
$about = mysqli_fetch_assoc($about_query);

$skills_query = mysqli_query($conn, "SELECT * FROM skills ORDER BY percentage DESC");
$projects_query = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
$education_query = mysqli_query($conn, "SELECT * FROM education ORDER BY year DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($about['name']); ?> | Portfolio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
        }

        /* ================= NAVBAR ================= */
        .navbar {
            background: #0d1117 !important;
            padding: 15px 0;
            transition: 0.3s;
        }

        .navbar-brand {
            font-size: 22px;
            letter-spacing: 1px;
        }

        .nav-link {
            margin-left: 20px;
            position: relative;
            color: rgba(255, 255, 255, 0.9) !important;
            /* normal state – thoda light white */
            font-weight: 500;
            padding: 0.55rem 1.1rem;
            /* padding badhao clickable area ke liye */
            border-radius: 8px;
            /* rounded corners pop feel ke liye */
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            /* background pseudo-element ko contain karega */
            z-index: 1;
            /* text upar rahe */
        }

        /* Background pop layer (center se scale karke pop karega) */
        .nav-link::before {
            content: "";
            position: absolute;
            inset: 0;
            /* full width-height cover */
            background: #0d6efd;
            /* tera blue color */
            border-radius: 8px;
            transform: scale(0);
            /* shuru mein zero size */
            opacity: 0;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: -1;
            /* text ke peeche */
        }

        /* Optional: agar gradient background chahiye to yeh use kar */
        .nav-link::before {
            background: linear-gradient(45deg, #0d6efd, #00c6ff);
        }

        /* Hover pe pop effect */
        .nav-link:hover {
            color: white !important;
            transform: translateY(-3px);
            /* thoda upar uthao (lift feel) */
            box-shadow: 0 8px 25px rgba(13, 110, 253, 0.4);
            /* soft blue glow/shadow */
        }

        /* Background smoothly pop kare */
        .nav-link:hover::before {
            transform: scale(1);
            /* full size */
            opacity: 1;
        }

        /* ────────────────────────────────────────────────
   Agar underline bhi rakhna hai (tera original + pop background)
   ──────────────────────────────────────────────── */
        .nav-link::after {
            content: "";
            position: absolute;
            width: 0;
            height: 3px;
            left: 50%;
            bottom: 6px;
            /* thoda upar rakha taaki background se clash na ho */
            background: white;
            /* white underline pop ke saath */
            transition: all 0.4s ease;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .nav-link:hover::after {
            width: 60%;
            /* center se expand – short & clean */
        }

        /* Active link (agar current page highlight karna hai) */
        .nav-link.active {
            color: #0d6efd !important;
            background: rgba(13, 110, 253, 0.15);
            box-shadow: inset 0 0 10px rgba(13, 110, 253, 0.2);
        }

        /* ================= HERO ================= */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: white;
            text-align: center;
        }

        /* Wrapper zaroori hai overlay ke liye */
        .hero-avatar {
            position: relative;
            display: inline-block;
            margin: 2.5rem auto;
        }

        /* Base image styling */
        .hero img {
            width: 260px;
            height: 260px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
            transition: all 0.55s ease;
        }

        /* Continuous gentle floating / hilna */
        .hero img {
            animation: gentle-float 7s ease-in-out infinite;
        }

        @keyframes gentle-float {

            0%,
            100% {
                transform: translateY(0) scale(1);
            }

            50% {
                transform: translateY(-14px) scale(1.015);
            }
        }

        /* Hover pe sab attractive changes */
        .hero-avatar:hover img {
            animation-play-state: paused;
            /* floating ruk jaye */
            transform: scale(1.09) translateY(-12px);
            filter: blur(3px) brightness(0.92);
            box-shadow: 0 25px 70px rgba(13, 110, 253, 0.55);
            border-color: #0d6efd;
            border-width: 7px;
        }

        /* Attractive color overlay (blue-cyan gradient tint) */
        .hero-avatar::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: linear-gradient(135deg,
                    rgba(13, 110, 253, 0.38),
                    rgba(0, 198, 255, 0.28));
            opacity: 0;
            transition: opacity 0.6s ease;
            pointer-events: none;
            mix-blend-mode: overlay;
            /* color blending ka magic */
        }

        .hero-avatar:hover::after {
            opacity: 1;
        }




        .hero h1 {
            font-size: 48px;
            font-weight: 700;
        }

        .hero p {
            max-width: 600px;
            margin: auto;
        }

        /* Social icon hover */
        .hero a i {
            transition: 0.3s;
        }

        .hero a:hover i {
            color: #0d6efd;
            transform: translateY(-5px);
        }

        /* ================= SECTIONS ================= */
        section {
            padding: 80px 0;
        }

        .section-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 60px;
            text-align: center;
            position: relative;
            color: #1e293b;
            letter-spacing: 1px;
        }

        /* Animated Gradient Underline */
        .section-title::after {
            content: "";
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #0d6efd, #00c6ff);
            display: block;
            margin: 15px auto 0;
            border-radius: 50px;
            transition: 0.4s ease;
        }

        .section-title:hover::after {
            width: 120px;
        }

        /* ================= CARDS ================= */

        .card {
            border: none;
            border-radius: 18px;
            padding: 20px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.4s ease;
        }

        /* Premium Hover Effect */
        .card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 45px rgba(13, 110, 253, 0.15);
        }

        /* Subtle border glow */
        .card::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 18px;
            padding: 1px;
            background: linear-gradient(45deg, transparent, #0d6efd33, transparent);
            -webkit-mask:
                linear-gradient(#fff 0 0) content-box,
                linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
        }

        /* ================= SKILLS ================= */

        .progress {
            height: 12px;
            border-radius: 50px;
            background: #e9ecef;
            overflow: hidden;
            margin-top: 10px;
        }

        /* Animated Gradient Skill Bar */
        .progress-bar {
            border-radius: 50px;
            background: linear-gradient(90deg, #0d6efd, #00c6ff);
            transition: width 1.8s cubic-bezier(.4, 2, .6, 1);
            font-size: 11px;
            font-weight: 600;
        }

        /* Skill percentage text alignment */
        .progress-bar span {
            padding-right: 8px;
        }

        /* ================= PROJECT IMAGE ================= */
        .project-img {
            height: 220px;
            object-fit: cover;
            border-radius: 15px 15px 0 0;
            transition: 0.4s;
        }

        .card:hover .project-img {
            transform: scale(1.05);
        }

        /* ================= BUTTON HOVER ================= */
        .btn-primary {
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: #0b5ed7;
            transform: translateY(-3px);
        }

        /* ================= CONTACT FORM ================= */
        form.card {
            border-radius: 20px;
            transition: 0.3s;
        }

        form.card:hover {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        /* ================= FOOTER ================= */
        footer {
            background: #0d1117;
            color: white;
            padding: 20px 0;
        }

        /* ================= MOBILE NAVBAR FIX ================= */

        @media (max-width: 991px) {

            /* Navbar background when opened */
            .navbar-collapse {
                background: #0d1117;
                padding: 20px;
                border-radius: 10px;
                margin-top: 10px;
            }

            /* Nav links full width */
            .nav-link {
                margin-left: 0;
                padding: 12px 15px;
                font-size: 16px;
                border-radius: 8px;
                transition: 0.3s;
            }

            /* Hover effect for mobile */
            .nav-link:hover {
                background: rgba(13, 110, 253, 0.15);
                color: #0d6efd !important;
            }

            /* Center nav items */
            .navbar-nav {
                text-align: center;
            }

            /* Toggler button style */
            .navbar-toggler {
                border: none;
                outline: none;
                box-shadow: none;
            }

            /* ================= HERO SECTION ================= */

            .hero {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                text-align: center;
                padding: 120px 20px;
                background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
                color: white;
            }

            /* Profile Image */
            .hero img {
                width: 250px;
                height: 250px;
                border-radius: 50%;
                border: 6px solid white;
                object-fit: cover;
                margin-bottom: 25px;
                transition: 0.4s ease;
            }

            .hero img:hover {
                transform: scale(1.08);
            }

            /* Hero Heading */
            .hero h1 {
                font-size: 60px;
                font-weight: 800;
                margin-bottom: 20px;
                letter-spacing: 1px;
            }

            /* Hero Paragraph */
            .hero p {
                font-size: 20px;
                max-width: 700px;
                margin: auto;
                opacity: 0.9;
            }

            /* ================= RESPONSIVE ================= */

            /* Tablet */
            @media (max-width: 992px) {

                .hero {
                    padding: 100px 20px;
                }

                .hero img {
                    width: 180px;
                    height: 180px;
                }

                .hero h1 {
                    font-size: 42px;
                }

                .hero p {
                    font-size: 18px;
                }
            }

            /* Mobile */
            @media (max-width: 576px) {

                .hero {
                    min-height: auto;
                    padding: 80px 15px;
                }

                .hero img {
                    width: 140px;
                    height: 140px;
                }

                .hero h1 {
                    font-size: 28px;
                    line-height: 1.3;
                }

                .hero p {
                    font-size: 15px;
                    padding: 0 10px;
                }
            }
        }

        /* Extra Small Devices */
        @media (max-width: 576px) {

            .hero h1 {
                font-size: 26px;
            }

            .hero p {
                font-size: 14px;
                padding: 0 15px;
            }

            .hero img {
                width: 130px;
                height: 130px;
            }

            /* Navbar collapse spacing */
            .navbar-collapse {
                padding: 15px;
            }
        }
    </style>

</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">

            <a class="navbar-brand fw-bold" href="#home">
                <?php echo htmlspecialchars($about['name']); ?>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#skills">Skills</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#education">Education</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#projects">Projects</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <!-- HERO -->
    <section class="hero text-center" id="home">
        <div class="container">

            <?php if (!empty($about['profile_image'])): ?>
                <img src="../assets/uploads/<?php echo htmlspecialchars($about['profile_image']); ?>"
                    class="rounded-circle mb-3" width="160" height="160">
            <?php endif; ?>

            <h1><?php echo htmlspecialchars($about['name'] ?? ''); ?></h1>

            <p class="lead"><?php echo htmlspecialchars($about['bio'] ?? ''); ?></p>

            <!-- Social Links -->
            <div class="mt-3">

                <?php if (!empty($about['github'])): ?>
                    <a href="<?php echo htmlspecialchars($about['github']); ?>" target="_blank" class="text-white mx-2">
                        <i class="fab fa-github fa-lg"></i>
                    </a>
                <?php endif; ?>

                <?php if (!empty($about['linkedin'])): ?>
                    <a href="<?php echo htmlspecialchars($about['linkedin']); ?>" target="_blank" class="text-white mx-2">
                        <i class="fab fa-linkedin fa-lg"></i>
                    </a>
                <?php endif; ?>

                <?php if (!empty($about['leetcode'])): ?>
                    <a href="<?php echo htmlspecialchars($about['leetcode']); ?>" target="_blank" class="text-white mx-2">
                        <i class="fas fa-code fa-lg"></i>
                    </a>
                <?php endif; ?>

                <?php if (!empty($about['email'])): ?>
                    <a href="mailto:<?php echo htmlspecialchars($about['email']); ?>" class="text-white mx-2">
                        <i class="fas fa-envelope fa-lg"></i>
                    </a>
                <?php endif; ?>

            </div>

            <!-- Resume & CV Buttons -->
            <div class="mt-4">

                <?php if (!empty($about['resume'])): ?>
                    <a href="../assets/uploads/<?php echo htmlspecialchars($about['resume']); ?>" target="_blank"
                        class="btn btn-light me-2">
                        Download Resume
                    </a>
                <?php endif; ?>

                <?php if (!empty($about['cv'])): ?>
                    <a href="../assets/uploads/<?php echo htmlspecialchars($about['cv']); ?>" target="_blank"
                        class="btn btn-outline-light">
                        Download CV
                    </a>
                <?php endif; ?>

            </div>

        </div>
    </section>


    <div class="container py-5">

        <!-- SKILLS -->

        <section id="skills">
            <h2 class="section-title text-center">Skills</h2>
            <div class="row">
                <?php while ($skill = mysqli_fetch_assoc($skills_query)): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card p-4 shadow-sm">
                            <h5><?php echo htmlspecialchars($skill['skill_name']); ?></h5>
                            <div class="progress">
                                <div class="progress-bar" style="width: <?php echo (int) $skill['percentage']; ?>%">
                                    <?php echo (int) $skill['percentage']; ?>%
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>


        <!-- EDUCATION -->

        <section id="education">
            <h2 class="section-title text-center mt-5">Education</h2>
            <div class="row">

                <?php while ($edu = mysqli_fetch_assoc($education_query)): ?>

                    <?php
                    $level = htmlspecialchars($edu['level'] ?? '');
                    $institute = htmlspecialchars($edu['institute'] ?? '');
                    $year = htmlspecialchars($edu['year'] ?? '');
                    $board = htmlspecialchars($edu['board'] ?? '');
                    $stream = htmlspecialchars($edu['stream'] ?? '');
                    $percentage = htmlspecialchars($edu['percentage'] ?? '');
                    $cgpa = htmlspecialchars($edu['cgpa'] ?? '');
                    $status = htmlspecialchars($edu['status'] ?? '');
                    $description = htmlspecialchars($edu['description'] ?? '');
                    $achievements = htmlspecialchars($edu['achievements'] ?? '');
                    ?>

                    <div class="col-md-6 mb-4">
                        <div class="card p-4 shadow-sm">

                            <?php if ($level): ?>
                                <h5 class="fw-bold text-primary"><?php echo $level; ?></h5>
                            <?php endif; ?>

                            <?php if ($institute): ?>
                                <p><strong>Institute:</strong> <?php echo $institute; ?></p>
                            <?php endif; ?>

                            <?php if ($board): ?>
                                <p><strong>Board/University:</strong> <?php echo $board; ?></p>
                            <?php endif; ?>

                            <?php if ($stream): ?>
                                <p><strong>Stream:</strong> <?php echo $stream; ?></p>
                            <?php endif; ?>

                            <?php if ($year): ?>
                                <p><strong>Year:</strong> <?php echo $year; ?></p>
                            <?php endif; ?>

                            <?php if ($percentage): ?>
                                <p><strong>Percentage:</strong> <?php echo $percentage; ?></p>
                            <?php endif; ?>

                            <?php if ($cgpa): ?>
                                <p><strong>CGPA:</strong> <?php echo $cgpa; ?></p>
                            <?php endif; ?>

                            <?php if ($status): ?>
                                <p><strong>Status:</strong> <?php echo $status; ?></p>
                            <?php endif; ?>

                            <?php if ($description): ?>
                                <p><strong>Description:</strong> <?php echo $description; ?></p>
                            <?php endif; ?>

                            <?php if ($achievements): ?>
                                <p><strong>Achievements:</strong> <?php echo $achievements; ?></p>
                            <?php endif; ?>

                            <?php if (!empty($edu['certificate'])): ?>
                                <p><a href="../assets/uploads/<?php echo $edu['certificate']; ?>" target="_blank"
                                        class="btn btn-sm btn-outline-primary">View Certificate</a></p>
                            <?php endif; ?>

                            <?php if (!empty($edu['marksheet'])): ?>
                                <p><a href="../assets/uploads/<?php echo $edu['marksheet']; ?>" target="_blank"
                                        class="btn btn-sm btn-outline-success">View Marksheet</a></p>
                            <?php endif; ?>

                        </div>
                    </div>

                <?php endwhile; ?>

            </div>
        </section>

        <!-- PROJECTS -->

        <section id="projects">
            <h2 class="section-title text-center mt-5">Projects</h2>
            <div class="row">
                <?php while ($project = mysqli_fetch_assoc($projects_query)): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm">
                            <img src="../assets/uploads/<?php echo $project['image']; ?>" class="card-img-top project-img">
                            <div class="card-body text-center">
                                <h5 class="fw-bold"><?php echo htmlspecialchars($project['title']); ?></h5>
                                <p><?php echo htmlspecialchars(substr($project['description'], 0, 100)); ?>...</p>
                                <a href="#" class="btn btn-primary btn-sm mt-2">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>


        <!-- CONTACT -->
        <section id="contact">
            <h2 class="section-title text-center mt-5">Contact Me</h2>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <form action="/portfolio/admin/contact_submit.php" method="POST">

                        <input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required
                            pattern="^[A-Za-z\s]+$" title="Only letters and spaces are allowed">
                        <input type="email" name="email" class="form-control mb-3" placeholder="Your Email" required>
                        <textarea name="message" class="form-control mb-3" rows="4" placeholder="Your Message"
                            required></textarea>

                        <button type="submit" name="submit" class="btn btn-primary w-100 py-2">
                            Send Message
                        </button>

                    </form>
                </div>
            </div>
        </section>

    </div>


    <footer class="text-center py-3">
        © <?php echo date('Y'); ?> <?php echo htmlspecialchars($about['name']); ?> | All Rights Reserved
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                const navbarCollapse = document.querySelector('.navbar-collapse');
                if (navbarCollapse.classList.contains('show')) {
                    new bootstrap.Collapse(navbarCollapse).toggle();
                }
            });
        });
    </script>
</body>

</html>