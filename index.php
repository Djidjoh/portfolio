<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Djidjoho Prince Junior AGBODJOGBE - Testeur QA</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        /* Navigation */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            z-index: 1000;
            padding: 1rem 0;
        }

        nav ul {
            display: flex;
            justify-content: center;
            list-style: none;
            flex-wrap: wrap;
        }

        nav ul li {
            margin: 0 1.5rem;
        }

        nav ul li a {
            text-decoration: none;
            color: #667eea;
            font-weight: 600;
            transition: all 0.3s;
            position: relative;
        }

        nav ul li a:hover {
            color: #764ba2;
        }

        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #764ba2;
            transition: width 0.3s;
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
            color: black;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease;
        }

        .hero-content h2 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: #f0f0f0;
            animation: fadeInUp 1s ease 0.2s both;
        }

        .hero-content p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 2rem;
            animation: fadeInUp 1s ease 0.4s both;
        }

        .btn {
            display: inline-block;
            padding: 1rem 2rem;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            animation: fadeInUp 1s ease 0.6s both;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        /* Sections */
        section {
            padding: 5rem 2rem;
            background: white;
        }

        section:nth-child(even) {
            background: #f8f9fa;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        h2 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            color: #667eea;
            position: relative;
        }

        h2::after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            margin: 1rem auto;
        }

        /* Compétences */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .skill-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .skill-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
        }

        .skill-card h3 {
            color: #667eea;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .skill-card ul {
            list-style: none;
        }

        .skill-card ul li {
            padding: 0.5rem 0;
            padding-left: 1.5rem;
            position: relative;
        }

        .skill-card ul li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #764ba2;
            font-weight: bold;
        }

        /* Projets */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .project-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .project-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.3);
        }

        .project-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
        }

        .project-header h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .project-body {
            padding: 1.5rem;
        }

        .project-body h4 {
            color: #667eea;
            margin-top: 1rem;
            margin-bottom: 0.5rem;
        }

        .bug-item {
            background: #f8f9fa;
            padding: 1rem;
            margin: 0.5rem 0;
            border-left: 4px solid #764ba2;
            border-radius: 5px;
        }

        /* Rapport de Bug */
        .bug-report {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin: 2rem 0;
        }

        .bug-report h3 {
            color: #e74c3c;
            margin-bottom: 1rem;
        }

        .bug-detail {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 1rem;
            margin: 1rem 0;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .bug-detail strong {
            color: #667eea;
        }

        .priority {
            display: inline-block;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .priority-high {
            background: #e74c3c;
            color: white;
        }

        .priority-medium {
            background: #f39c12;
            color: white;
        }

        /* Cas de Test */
        .test-case-table {
            width: 100%;
            border-collapse: collapse;
            margin: 2rem 0;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border-radius: 15px;
            overflow: hidden;
        }

        .test-case-table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .test-case-table th,
        .test-case-table td {
            padding: 1rem;
            text-align: left;
        }

        .test-case-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        .test-case-table tbody tr:hover {
            background: #e9ecef;
        }

        /* Contact */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .contact-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s;
            text-decoration: none;
        }

        .contact-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
        }

        .contact-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .contact-card p {
            font-size: 1.1rem;
        }

        /* Footer */
        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 2rem;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .hero-content h2 {
                font-size: 1.3rem;
            }
            
            nav ul li {
                margin: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <ul>
            <li><a href="#accueil">Accueil</a></li>
            <li><a href="#competences">Compétences</a></li>
            <li><a href="#projets">Projets</a></li>
            <li><a href="#bugs">Rapports de Bugs</a></li>
            <li><a href="#tests">Cas de Test</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section id="accueil" class="hero">
        <div class="hero-content">
            <h1>Djidjoho Prince Junior AGBODJOGBE</h1>
            <h2>Testeur QA Junior | Tests Manuels</h2>
            <p>Titulaire d'une licence en Systèmes Informatiques et Logiciels, je suis spécialisé dans les tests manuels de sites web et applications. J'aide à améliorer la qualité, la performance et l'expérience utilisateur des produits numériques.</p>
            <a href="#projets" class="btn">Voir mes projets</a>
        </div>
    </section>

    <!-- Compétences -->
    <section id="competences">
        <div class="container">
            <h2>Mes Compétences QA</h2>
            <div class="skills-grid">
                <div class="skill-card">
                    <h3>Tests Fonctionnels</h3>
                    <ul>
                        <li>Validation des fonctionnalités</li>
                        <li>Tests de régression</li>
                        <li>Tests d'intégration</li>
                        <li>Tests exploratoires</li>
                    </ul>
                </div>
                <div class="skill-card">
                    <h3>Tests UX/UI</h3>
                    <ul>
                        <li>Ergonomie des interfaces</li>
                        <li>Navigation utilisateur</li>
                        <li>Cohérence visuelle</li>
                        <li>Accessibilité</li>
                    </ul>
                </div>
                <div class="skill-card">
                    <h3>Compatibilité</h3>
                    <ul>
                        <li>Tests multi-navigateurs</li>
                        <li>Chrome, Firefox, Safari</li>
                        <li>Tests mobiles (Android/iOS)</li>
                        <li>Responsive design</li>
                    </ul>
                </div>
                <div class="skill-card">
                    <h3>Outils & Documentation</h3>
                    <ul>
                        <li>Jira / Trello</li>
                        <li>Google Docs / Notion</li>
                        <li>Rédaction de rapports</li>
                        <li>Manuels de tests</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Projets -->
    <section id="projets">
        <div class="container">
            <h2>Projets de Test</h2>
            <div class="projects-grid">
                <div class="project-card">
                    <div class="project-header">
                        <h3>Site E-commerce</h3>
                        <p>Test complet d'une plateforme de vente en ligne</p>
                    </div>
                    <div class="project-body">
                        <h4>Objectif</h4>
                        <p>Valider le parcours d'achat complet et la gestion du panier</p>
                        
                        <h4>Types de tests</h4>
                        <ul>
                            <li>Tests fonctionnels du panier</li>
                            <li>Tests de paiement</li>
                            <li>Tests UX du processus d'achat</li>
                            <li>Compatibilité mobile et desktop</li>
                        </ul>
                        
                        <h4>Bugs détectés</h4>
                        <div class="bug-item">
                            <strong>Bug 1:</strong> Calcul incorrect des frais de livraison pour les commandes internationales
                        </div>
                        <div class="bug-item">
                            <strong>Bug 2:</strong> Bouton "Payer" désactivé après modification du panier
                        </div>
                        <div class="bug-item">
                            <strong>Bug 3:</strong> Images produits non affichées sur Safari mobile
                        </div>
                    </div>
                </div>

                <div class="project-card">
                    <div class="project-header">
                        <h3>Application Mobile Banking</h3>
                        <p>Tests de sécurité et d'ergonomie</p>
                    </div>
                    <div class="project-body">
                        <h4>Objectif</h4>
                        <p>Vérifier la sécurité des transactions et l'expérience utilisateur</p>
                        
                        <h4>Types de tests</h4>
                        <ul>
                            <li>Tests de connexion/authentification</li>
                            <li>Tests de transferts d'argent</li>
                            <li>Tests de performance</li>
                            <li>Tests d'accessibilité</li>
                        </ul>
                        
                        <h4>Bugs détectés</h4>
                        <div class="bug-item">
                            <strong>Bug 1:</strong> Session non expirée après 30 minutes d'inactivité
                        </div>
                        <div class="bug-item">
                            <strong>Bug 2:</strong> Message d'erreur peu clair lors d'échec de transaction
                        </div>
                        <div class="bug-item">
                            <strong>Bug 3:</strong> Clavier ne se ferme pas après validation du montant
                        </div>
                    </div>
                </div>

                <div class="project-card">
                    <div class="project-header">
                        <h3>Plateforme de Streaming</h3>
                        <p>Tests de performance et compatibilité</p>
                    </div>
                    <div class="project-body">
                        <h4>Objectif</h4>
                        <p>Assurer une lecture fluide sur tous les appareils</p>
                        
                        <h4>Types de tests</h4>
                        <ul>
                            <li>Tests de lecture vidéo</li>
                            <li>Tests de qualité (HD, 4K)</li>
                            <li>Tests multi-appareils</li>
                            <li>Tests de recherche et filtres</li>
                        </ul>
                        
                        <h4>Bugs détectés</h4>
                        <div class="bug-item">
                            <strong>Bug 1:</strong> Vidéo se bloque après 15 minutes sur Firefox
                        </div>
                        <div class="bug-item">
                            <strong>Bug 2:</strong> Sous-titres désynchronisés de 3 secondes
                        </div>
                        <div class="bug-item">
                            <strong>Bug 3:</strong> Barre de progression disparaît en mode plein écran
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Rapports de Bugs -->
    <section id="bugs">
        <div class="container">
            <h2>Exemples de Rapports de Bugs</h2>
            
            <div class="bug-report">
                <h3>🐞 Bug #001 - Bouton "Valider" ne fonctionne pas sur le formulaire de contact</h3>
                
                <div class="bug-detail">
                    <strong>Environnement:</strong>
                    <span>Chrome 120, Windows 11, Résolution 1920x1080</span>
                </div>
                
                <div class="bug-detail">
                    <strong>Étapes:</strong>
                    <div>
                        1. Accéder à la page Contact<br>
                        2. Remplir tous les champs (nom, email, message)<br>
                        3. Cliquer sur le bouton "Valider"<br>
                        4. Observer le résultat
                    </div>
                </div>
                
                <div class="bug-detail">
                    <strong>Résultat attendu:</strong>
                    <span>Le formulaire est envoyé et un message de confirmation s'affiche</span>
                </div>
                
                <div class="bug-detail">
                    <strong>Résultat obtenu:</strong>
                    <span>Rien ne se passe au clic, le formulaire reste affiché sans message d'erreur</span>
                </div>
                
                <div class="bug-detail">
                    <strong>Priorité:</strong>
                    <span class="priority priority-high">Haute</span>
                </div>
                
                <div class="bug-detail">
                    <strong>Sévérité:</strong>
                    <span class="priority priority-high">Bloquante</span>
                </div>
                
                <div class="bug-detail">
                    <strong>Preuve:</strong>
                    <span>Capture d'écran disponible - Console affiche "TypeError: submit is not a function"</span>
                </div>
            </div>

            <div class="bug-report">
                <h3>🐞 Bug #002 - Images produits mal alignées sur mobile</h3>
                
                <div class="bug-detail">
                    <strong>Environnement:</strong>
                    <span>Safari iOS 17, iPhone 13, Mode portrait</span>
                </div>
                
                <div class="bug-detail">
                    <strong>Étapes:</strong>
                    <div>
                        1. Ouvrir le site sur iPhone<br>
                        2. Naviguer vers la page "Produits"<br>
                        3. Observer l'affichage des images
                    </div>
                </div>
                
                <div class="bug-detail">
                    <strong>Résultat attendu:</strong>
                    <span>Les images sont centrées et alignées dans leur conteneur</span>
                </div>
                
                <div class="bug-detail">
                    <strong>Résultat obtenu:</strong>
                    <span>Les images débordent sur la droite et ne sont pas centrées</span>
                </div>
                
                <div class="bug-detail">
                    <strong>Priorité:</strong>
                    <span class="priority priority-medium">Moyenne</span>
                </div>
                
                <div class="bug-detail">
                    <strong>Sévérité:</strong>
                    <span class="priority priority-medium">Mineure</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Cas de Test -->
    <section id="tests">
        <div class="container">
            <h2>Exemples de Cas de Test</h2>
            
            <h3 style="color: #667eea; margin-top: 2rem;">Scénario : Connexion utilisateur</h3>
            <table class="test-case-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Description</th>
                        <th>Étapes</th>
                        <th>Résultat attendu</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>TC01</td>
                        <td>Connexion avec identifiants valides</td>
                        <td>1. Entrer email valide<br>2. Entrer mot de passe valide<br>3. Cliquer "Connexion"</td>
                        <td>Redirection vers le tableau de bord utilisateur</td>
                        <td>✅ Passé</td>
                    </tr>
                    <tr>
                        <td>TC02</td>
                        <td>Connexion avec mauvais mot de passe</td>
                        <td>1. Entrer email valide<br>2. Entrer mauvais mot de passe<br>3. Cliquer "Connexion"</td>
                        <td>Message d'erreur "Identifiants incorrects"</td>
                        <td>✅ Passé</td>
                    </tr>
                    <tr>
                        <td>TC03</td>
                        <td>Connexion avec email inexistant</td>
                        <td>1. Entrer email non enregistré<br>2. Entrer mot de passe<br>3. Cliquer "Connexion"</td>
                        <td>Message d'erreur "Compte introuvable"</td>
                        <td>❌ Échoué</td>
                    </tr>
                    <tr>
                        <td>TC04</td>
                        <td>Champs vides</td>
                        <td>1. Laisser tous les champs vides<br>2. Cliquer "Connexion"</td>
                        <td>Messages de validation "Champ obligatoire"</td>
                        <td>✅ Passé</td>
                    </tr>
                    <tr>
                        <td>TC05</td>
                        <td>Bouton "Mot de passe oublié"</td>
                        <td>1. Cliquer sur "Mot de passe oublié"</td>
                        <td>Redirection vers page de récupération</td>
                        <td>✅ Passé</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact">
        <div class="container">
            <h2>Me Contacter</h2>
            <div class="contact-grid">
                <a href="mailto:prince.agbodjogbe@example.com" class="contact-card">
                    <h3>📧 Email</h3>
                    <p>leaderagj2021@gmail.com</p>
                </a>
                <a href="https://wa.me/22900000000" class="contact-card" target="_blank">
                    <h3>💬 WhatsApp</h3>
                    <p>+229 90 64 15 58</p>
                </a>
                <a href="https://t.me/username" class="contact-card" target="_blank">
                    <h3>✈️ Telegram</h3>
                    <p>@prince_agbodjogbe</p>
                </a>
                <a href="https://linkedin.com/in/prince-agbodjogbe" class="contact-card" target="_blank">
                    <h3>💼 LinkedIn</h3>
                    <p>Prince Junior AGBODJOGBE</p>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Djidjoho Prince Junior AGBODJOGBE - Testeur QA Junior</p>
        <p>Portfolio créé pour démontrer mes compétences en tests manuels</p>
    </footer>
</body>
</html>