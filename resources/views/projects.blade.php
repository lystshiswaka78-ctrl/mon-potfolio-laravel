<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfolio professionnel de Lys, étudiant en informatique passionné par le développement web et l'IA.">
    <title>Lys | Développeur Web & IA</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        /* Styles rapides pour booster le visuel immédiatement */
        :root {
            --primary: #38bdf8;
            --dark: #0f172a;
            --card-bg: #1e293b;
        }

        body { font-family: 'Poppins', sans-serif; scroll-behavior: smooth; }

        /* Animation des cartes de compétences */
        .skill-card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(255,255,255,0.05);
            text-align: center;
        }
        .skill-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(56, 189, 248, 0.2);
            border-color: var(--primary);
        }
        .skill-icon i { font-size: 3rem; margin-bottom: 1rem; color: var(--primary); }

        /* Style des projets */
        .project-card {
            background: var(--card-bg);
            border-left: 4px solid var(--primary);
            border-radius: 10px;
            padding: 1.5rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            
        }
        .project-links a {
            color: white;
            font-size: 1.5rem;
            margin-right: 15px;
            transition: color 0.3s;
        }
        .project-links a:hover { color: var(--primary); }

        .admin-link {
            display: inline-block;
            margin-bottom: 10px;
            color: var(--primary);
            text-decoration: none;
            font-weight: bold;
            opacity: 0.6;
        }
        .admin-link:hover { opacity: 1; text-decoration: underline; }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <h2 class="logo">Lys<span>.</span></h2>
                <ul class="nav-menu">
                    <li><a href="#accueil" class="nav-link">Accueil</a></li>
                    <li><a href="#competences" class="nav-link">Compétences</a></li>
                    <li><a href="#projets" class="nav-link">Projets</a></li>
                    <li><a href="#contact" class="nav-link">Contact</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <section id="accueil" class="hero">
            <div class="hero-content">
                <div class="photo-container">
                    <img src="{{ asset('images/profil.jpg') }}" class="photo" alt="Photo de Lys">
                </div>
                <div class="hero-text">
                    <h1>Bonjour, je suis <span class="highlight">Lys</span></h1>
                    <p>Développeur Web & passionné d'IA. Je transforme vos idées en solutions numériques innovantes.</p>
                    <div class="hero-btns">
                        <a href="#projets" class="btn btn-primary">Mes Réalisations</a>
                        <a href="#contact" class="btn btn-outline">Me Contacter</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="competences" class="skills-section">
            <h2 class="section-title">Mes Compétences</h2>
            <div class="skills-grid">
                <div class="skill-card">
                    <div class="skill-icon"><i class="fab fa-html5"></i> <i class="fab fa-css3-alt"></i></div>
                    <h3>HTML5 & CSS3</h3>
                    <div class="skill-bar"><div class="progress" style="width: 90%"></div></div>
                    <p>Design responsive, Flexbox/Grid et animations CSS.</p>
                </div>

                <div class="skill-card">
                    <div class="skill-icon"><i class="fab fa-js"></i></div>
                    <h3>JavaScript</h3>
                    <div class="skill-bar"><div class="progress" style="width: 75%"></div></div>
                    <p>Applications dynamiques et manipulation du DOM.</p>
                </div>

                <div class="skill-card">
                    <div class="skill-icon"><i class="fab fa-python"></i></div>
                    <h3>Python & IA</h3>
                    <div class="skill-bar"><div class="progress" style="width: 80%"></div></div>
                    <p>Data Science, Automatisation et intégration d'IA.</p>
                </div>

                <div class="skill-card">
                    <div class="skill-icon"><i class="fab fa-laravel"></i></div>
                    <h3>PHP & Laravel</h3>
                    <div class="skill-bar"><div class="progress" style="width: 85%"></div></div>
                    <p>Développement backend robuste et gestion de bases de données.</p>
                </div>
            </div>
        </section>

        <section id="projets" class="projects-section">
            <h2 class="section-title">Mes Projets</h2>
            <div class="projects-grid">
                @forelse($projects as $project)
                    <article class="project-card">
                        <div>
                            <div class="project-icon"><i class="fas fa-code-branch"></i></div>
                            <h3>{{ $project->titre }}</h3>
                            <p>{{ $project->description }}</p>
                        </div>
                        
                        <div class="project-links">
                            @if($project->lien_github)
                                <a href="{{ $project->lien_github }}" target="_blank" title="Code Source">
                                    <i class="fab fa-github"></i>
                                </a>
                            @endif
                            
                            @if($project->lien_live)
                                <a href="{{ $project->lien_live }}" target="_blank" title="Démo Live">
                                    <i class="fas fa-rocket"></i>
                                </a>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <p>Aucun projet disponible pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section id="contact" class="contact-section">
            <h2 class="section-title">Lançons une discussion</h2>
            <div class="contact-container">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="contact-form">
                    @csrf 
                    <div class="form-group">
                        <input type="text" name="nom" placeholder="Votre Nom" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Votre Email" required>
                    </div>
                    <div class="form-group">
                        <textarea name="message" rows="5" placeholder="Parlez-moi de votre projet..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Envoyer le message <i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <a href="{{ route('projects.index') }}" class="admin-link">
                <i class="fas fa-user-shield"></i> Administration
            </a>
            <p>&copy; 2026 Lys. Fait avec passion.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-linkedin"></i></a>
                <a href="mailto:lystshiswaka78@gmail.com"><i class="fas fa-envelope"></i></a>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>