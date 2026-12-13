<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "HTML Fundamentals",
        "description" => "Learn page structure, semantic elements, headings, links and forms.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=800&q=80",
        "alt" => "Code displayed on a computer screen",
        "category" => [
            "Label" => "WEB DEVELOPMENT",
            "Level" => "Beginner",
            "Length" => 6
        ],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn_web_development/Getting_started/Your_first_website/Creating_the_content",
        "linkText" => "Explore HTML"
    ],
    [
        "title" => "CSS Styling",
        "description" => "Practice colors, typography, spacing, Flexbox, Grid and responsive layouts.",
        "image" => "https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?auto=format&fit=crop&w=800&q=80",
        "alt" => "Laptop showing a modern website design",
        "category" => [
            "Label" => "WEB DESIGN",
            "Level" => "Beginner",
            "Length" => 4
        ],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Styling_basics",
        "linkText" => "Explore CSS"
    ],
    [
        "title" => "Python Basics",
        "description" => "Understand variables, conditions, loops and simple problem-solving.",
        "image" => "https://images.unsplash.com/photo-1526379095098-d400fd0bf935?auto=format&fit=crop&w=800&q=80",
        "alt" => "Programming code on a computer display",
        "category" => [
            "Label" => "PROGRAMMING",
            "Level" => "Beginner",
            "Length" => 5
        ],
        "link" => "https://www.python.org/about/gettingstarted/",
        "linkText" => "Explore Python"
    ],
    [
        "title" => "JavaScript Essentials",
        "description" => "Add interactivity with functions, events and the DOM.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80",
        "alt" => "JavaScript code on a laptop screen",
        "category" => [
            "Label" => "PROGRAMMING",
            "Level" => "Intermediate",
            "Length" => 8
        ],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Scripting",
        "linkText" => "Explore JavaScript"
    ]
];

$beginnerCourses  = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries  = getCourseSummaries($featuredCourses);
$totalWeeks       = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="EduSpace is a student learning hub with courses, study resources and multimedia tutorials.">
  <title>EduSpace | Student Learning Hub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header" id="home">
    <div class="header-inner">
      <a class="brand" href="#home" aria-label="EduSpace home">
        <span class="brand-mark">E</span>
        <span><strong>EduSpace<span class="brand-dot">.</span></strong><small>STUDENT LEARNING HUB</small></span>
      </a>
      <p class="header-message">Learn today. Build your tomorrow.</p>
    </div>
  </header>

  <nav class="navbar" aria-label="Main navigation">
    <div class="nav-inner">
      <a href="#home">Home</a>
      <a href="#courses">Courses</a>
      <a href="#resources">Resources</a>
      <a href="#tutorials">Tutorials</a>
      <a href="#about">About</a>
      <a href="#contact">Contact</a>
    </div>
  </nav>

  <main class="page-layout">
    <div class="main-content">
      <section class="hero" aria-labelledby="hero-title">
        <div class="hero-copy">
          <p class="eyebrow">YOUR LEARNING JOURNEY STARTS HERE</p>
          <h1 id="hero-title">Make learning a <span>daily habit.</span></h1>
          <p class="hero-description">Explore useful courses, practical tutorials and study resources in one friendly place. Learn at your own pace and keep moving forward.</p>
          <a class="button" href="#courses">Explore courses <span aria-hidden="true">&rarr;</span></a>
          <div class="hero-note"><span class="note-dot"></span> Small steps today. Big progress tomorrow.</div>
        </div>
        <figure class="hero-figure">
          <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1100&q=85" alt="University students studying and working together around a table">
          <figcaption>Learn together, grow together.</figcaption>
        </figure>
      </section>

      <section class="section" id="courses">
        <div class="section-heading">
          <div><p class="eyebrow">START LEARNING</p><h2>Popular courses</h2></div>
          <p>Build practical skills with these beginner-friendly topics.</p>
        </div>
        <div class="course-grid">
          <?php foreach ($featuredCourses as $course): ?>
          <article class="course-card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <span class="tag"><?= $course["category"]["Label"] ?></span>
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <a href="<?= $course["link"] ?>" target="_blank" rel="noopener"><?= $course["linkText"] ?> <span aria-hidden="true">&rarr;</span></a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="section" id="beginner-courses">
        <div class="section-heading">
          <div><p class="eyebrow">FILTER WITH ARRAY_FILTER</p><h2>Beginner courses</h2></div>
          <p>Only the courses at Beginner level are shown here.</p>
        </div>
        <div class="course-grid">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="course-card">
            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
            <div class="card-body">
              <span class="tag"><?= $course["category"]["Label"] ?></span>
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <a href="<?= $course["link"] ?>" target="_blank" rel="noopener"><?= $course["linkText"] ?> <span aria-hidden="true">&rarr;</span></a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="section" id="at-a-glance">
        <div class="section-heading">
          <div><p class="eyebrow">MAP WITH ARRAY_MAP</p><h2>Course at a glance</h2></div>
          <p>Every course summarised in one short line.</p>
        </div>
        <ul class="glance-list">
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total-time">Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section class="section" id="resources">
        <div class="section-heading">
          <div><p class="eyebrow">STUDY SMARTER</p><h2>Learning resources</h2></div>
          <p>Helpful places to practise and revise your knowledge.</p>
        </div>
        <div class="resource-grid">
          <article class="resource-card">
            <span class="resource-icon">&#9642;</span>
            <div>
              <h3>Study notes</h3>
              <p>Read explanations and reference guides for computing topics.</p>
              <a href="https://www.geeksforgeeks.org/" target="_blank" rel="noopener">Browse resources &rarr;</a>
            </div>
          </article>

          <article class="resource-card">
            <span class="resource-icon">&#8984;</span>
            <div>
              <h3>Practice coding</h3>
              <p>Strengthen your skills by solving small programming challenges.</p>
              <a href="https://www.freecodecamp.org/learn/" target="_blank" rel="noopener">Start practising &rarr;</a>
            </div>
          </article>

          <article class="resource-card">
            <span class="resource-icon">&#9678;</span>
            <div>
              <h3>Web documentation</h3>
              <p>Use trusted documentation to understand web technologies.</p>
              <a href="https://developer.mozilla.org/" target="_blank" rel="noopener">Visit MDN &rarr;</a>
            </div>
          </article>
        </div>
      </section>

      <section class="section" id="tutorials">
        <div class="section-heading">
          <div><p class="eyebrow">LEARN WITH MULTIMEDIA</p><h2>Video and audio lessons</h2></div>
          <p>Use the media controls to play the sample content.</p>
        </div>

        <div class="media-grid">
          <article class="media-card">
            <div class="media-title">
              <span class="media-icon">&#9654;</span>
              <div>
                <h3>Video lesson sample</h3>
                <p>HTML5 video element with controls</p>
              </div>
            </div>
            <video controls preload="metadata" poster="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1000&q=80">
              <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
              Your browser does not support HTML5 video.
            </video>
            <p class="media-caption">Sample demonstration video. Replace the source with your own lesson video when available.</p>
          </article>

          <article class="media-card">
            <div class="media-title">
              <span class="media-icon">&#9834;</span>
              <div>
                <h3>Audio lesson sample</h3>
                <p>HTML5 audio element with controls</p>
              </div>
            </div>
            <div class="audio-panel">
              <span class="audio-art">&#9834;</span>
              <p>Listen to the sample audio</p>
              <audio controls preload="metadata">
                <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3" type="audio/mpeg">
                Your browser does not support HTML5 audio.
              </audio>
            </div>
            <p class="media-caption">Sample audio used to demonstrate the audio player. Replace it with a relevant learning recording.</p>
          </article>
        </div>
      </section>

      <section class="about-section" id="about">
        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1000&q=85" alt="Student using a laptop to study online">
        <div>
          <p class="eyebrow">ABOUT THE PLATFORM</p>
          <h2>A simple space for curious minds.</h2>
          <p>EduSpace is a student-focused learning resource platform. It brings together learning links, course introductions and multimedia examples to make independent study easier and more organised.</p>
          <p>Our aim is to encourage students to explore, practise and keep developing their skills.</p>
        </div>
      </section>
    </div>

    <aside class="sidebar" aria-label="Additional information">
      <section class="sidebar-card announcement">
        <p class="eyebrow">STAY UPDATED</p>
        <h2>Announcements</h2>
        <ul class="announcement-list">
          <li>
            <span class="list-dot"></span>
            <div><strong>Welcome to EduSpace</strong><small>Explore the learning sections and useful links.</small></div>
          </li>
          <li>
            <span class="list-dot"></span>
            <div><strong>Build a study routine</strong><small>Set aside time each day to practise.</small></div>
          </li>
          <li>
            <span class="list-dot"></span>
            <div><strong>Keep exploring</strong><small>Check back for more learning materials.</small></div>
          </li>
        </ul>
      </section>

      <section class="sidebar-card">
        <p class="eyebrow">USEFUL WEBSITES</p>
        <h2>Quick links</h2>
        <ul class="quick-links">
          <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools <span>&#8599;</span></a></li>
          <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs <span>&#8599;</span></a></li>
          <li><a href="https://www.freecodecamp.org/" target="_blank" rel="noopener">freeCodeCamp <span>&#8599;</span></a></li>
          <li><a href="https://www.python.org/" target="_blank" rel="noopener">Python.org <span>&#8599;</span></a></li>
        </ul>
      </section>

      <section class="sidebar-card tips-card">
        <p class="eyebrow">A LITTLE REMINDER</p>
        <h2>Study tips</h2>
        <ol>
          <li>Set a clear daily goal.</li>
          <li>Practise what you learn.</li>
          <li>Take short breaks.</li>
          <li>Review your notes regularly.</li>
        </ol>
      </section>

      <blockquote class="quote-card">
        &ldquo;The beautiful thing about learning is that nobody can take it away from you.&rdquo;
        <cite>&mdash; B. B. King</cite>
      </blockquote>
    </aside>
  </main>

  <footer class="site-footer" id="contact">
    <div class="footer-inner">
      <div class="footer-brand">
        <a class="brand footer-logo" href="#home">
          <span class="brand-mark">E</span>
          <span><strong>EduSpace<span class="brand-dot">.</span></strong><small>STUDENT LEARNING HUB</small></span>
        </a>
        <p>A friendly place to discover resources, practise skills and keep learning.</p>
      </div>

      <div>
        <h2>Explore</h2>
        <ul>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#tutorials">Tutorials</a></li>
        </ul>
      </div>

      <div>
        <h2>Contact</h2>
        <p>Student Learning Platform</p>
        <a href="mailto:info@eduspace.example">info@eduspace.example</a>
      </div>
    </div>

    <div class="copyright">
      <p>&copy; 2026 EduSpace. Created for the 5CS045 Week 2 Workshop.</p>
    </div>
  </footer>
</body>
</html>
