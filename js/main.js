/*
 * Voteko frontend interactions.
 * Everything is plain JavaScript so the project stays beginner-friendly.
 */

const translations = {
    en: {
        nav_home: 'Home',
        nav_features: 'Features',
        nav_how: 'How It Works',
        nav_leaderboard: 'Leaderboard',
        login: 'Login',
    },
    fr: {
        nav_home: 'Accueil',
        nav_features: 'Fonctionnalités',
        nav_how: 'Fonctionnement',
        nav_leaderboard: 'Classement',
        login: 'Connexion',
    },
};

const frenchText = {
    'Hackathon Evaluation Platform': "Plateforme d'évaluation de hackathon",
    'Evaluate. Rank.': 'Évaluez. Classez.',
    'Recognize Excellence.': "Récompensez l'excellence.",
    'Voteko centralizes project evaluation, automates score calculations, and generates transparent rankings through a structured multi-phase judging process.': "Voteko centralise l'évaluation des projets, automatise le calcul des scores et génère un classement transparent grâce à un processus structuré en plusieurs phases.",
    'Get Started': 'Commencer',
    'View Leaderboard': 'Voir le classement',
    'Project Management': 'Gestion des projets',
    'Live evaluation overview': "Vue d'ensemble des évaluations",
    'Active': 'Actif',
    'Teams': 'Équipes',
    'Avg Score': 'Score moyen',
    'Judges': 'Jurés',
    'Professional judging without spreadsheet chaos.': 'Une évaluation professionnelle sans le chaos des tableurs.',
    'Clean tools for organizers, committee members, recruiters, and jury teams.': 'Des outils clairs pour les organisateurs, les membres du comité, les recruteurs et les jurés.',
    'Add teams, upload project visuals, attach demo links, and track every submission in one dashboard.': 'Ajoutez des équipes, importez des visuels, joignez des liens de démonstration et suivez toutes les soumissions depuis un seul espace.',
    'Multi-Phase Evaluation': 'Évaluation en plusieurs phases',
    'Separate committee and recruiter judging with criteria tailored to each phase.': "Séparez l'évaluation du comité et celle des recruteurs avec des critères adaptés à chaque phase.",
    'Automated Scoring': 'Calcul automatique des scores',
    'Totals are calculated instantly and stored only when every criterion is complete.': 'Les totaux sont calculés instantanément et enregistrés uniquement lorsque tous les critères sont complétés.',
    'Final rankings combine both evaluation phases and sort teams automatically.': "Le classement final combine les deux phases d'évaluation et trie automatiquement les équipes.",
    'Role-Based Access': 'Accès selon le rôle',
    'Admins, committee judges, and recruiters each see the workspace they need.': "Les administrateurs, membres du comité et recruteurs disposent chacun de l'espace dont ils ont besoin.",
    'Evaluation Validation': 'Validation des évaluations',
    'JavaScript and PHP validation prevent incomplete evaluations from affecting the ranking.': "Les validations JavaScript et PHP empêchent les évaluations incomplètes d'affecter le classement.",
    'The Voteko workflow.': 'Le fonctionnement de Voteko.',
    'Five simple steps move a hackathon from submissions to a transparent final ranking.': "Cinq étapes simples mènent un hackathon des soumissions jusqu'à un classement final transparent.",
    'Register Projects': 'Enregistrer les projets',
    'Admins create team cards with project details, demo links, and images.': "Les administrateurs créent les fiches d'équipe avec les détails du projet, les liens de démonstration et les images.",
    'Committee Evaluation': 'Évaluation du comité',
    'Committee members evaluate innovation, quality, teamwork, and documentation.': "Les membres du comité évaluent l'innovation, la qualité, le travail d'équipe et la documentation.",
    'Recruiter Evaluation': 'Évaluation des recruteurs',
    'Recruiters score technical depth, presentation quality, and employability signals.': "Les recruteurs évaluent la profondeur technique, la qualité de la présentation et les signaux d'employabilité.",
    'Automatic Scoring': 'Calcul automatique',
    'Phase totals are calculated server-side and kept consistent with the interface.': "Les totaux de chaque phase sont calculés côté serveur et restent cohérents avec l'interface.",
    'Leaderboard Ranking': 'Classement final',
    'The final leaderboard ranks all teams from highest combined score to lowest.': 'Le classement final ordonne toutes les équipes du score combiné le plus élevé au plus faible.',
    'Who uses Voteko?': 'Qui utilise Voteko ?',
    'Designed for the people who make hackathon judging reliable, fair, and fast.': "Conçu pour celles et ceux qui rendent l'évaluation des hackathons fiable, équitable et rapide.",
    'Organizers': 'Organisateurs',
    'Trainers': 'Formateurs',
    'Committee Members': 'Membres du comité',
    'Recruiters': 'Recruteurs',
    'Jury Members': 'Membres du jury',
    'Clear access to the information and scoring tools needed for each judging responsibility.': "Un accès clair aux informations et aux outils de notation nécessaires à chaque responsabilité d'évaluation.",
    'Built to replace fragile judging workflows.': "Conçu pour remplacer les processus d'évaluation fragiles.",
    'Hackathons move quickly, but scoring should still be structured and auditable. Voteko gives organizers a clear system for collecting evaluations, validating every criterion, and ranking projects without manual formulas.': "Les hackathons avancent vite, mais la notation doit rester structurée et vérifiable. Voteko offre aux organisateurs un système clair pour recueillir les évaluations, valider chaque critère et classer les projets sans formules manuelles.",
    'Structured evaluation:': 'Évaluation structurée :',
    'every judge follows the same criteria.': 'chaque juré suit les mêmes critères.',
    'Transparent scoring:': 'Notation transparente :',
    'phase totals stay visible to administrators.': 'les totaux des phases restent visibles pour les administrateurs.',
    'Live rankings:': 'Classement en direct :',
    'the leaderboard updates from saved scores.': 'le classement se met à jour à partir des scores enregistrés.',
    'Ready to Evaluate Smarter?': 'Prêt à évaluer plus efficacement ?',
    'Start with the admin dashboard, add your teams, and let judges score cleanly.': "Commencez par l'espace administrateur, ajoutez vos équipes et laissez les jurés noter simplement.",
    'Start Now': 'Commencer maintenant',
    'Welcome Back': 'Bon retour',
    'Sign in to continue to your Voteko workspace.': 'Connectez-vous pour accéder à votre espace Voteko.',
    'Email Address': 'Adresse e-mail',
    'Password': 'Mot de passe',
    'Login': 'Connexion',
    'Demo accounts': 'Comptes de démonstration',
    'Password: password123': 'Mot de passe : password123',
    'Live Ranking': 'Classement en direct',
    'Leaderboard': 'Classement',
    'Teams are automatically sorted by their combined committee and recruiter evaluation scores.': 'Les équipes sont automatiquement classées selon la somme des scores du comité et des recruteurs.',
    'No teams are registered yet.': "Aucune équipe n'est encore enregistrée.",
    'Rank': 'Rang',
    'Team & project': 'Équipe et projet',
    'Committee': 'Comité',
    'Recruiter': 'Recruteur',
    'Overall score': 'Score global',
    'Copyright 2026 Voteko Platform. All rights reserved.': 'Copyright 2026 Plateforme Voteko. Tous droits réservés.',
    'Voteko hackathon evaluation system': "Système d'évaluation de hackathon Voteko",
    'Dashboard': 'Tableau de bord',
    'Projects / Teams': 'Projets / Équipes',
    'Evaluations': 'Évaluations',
    'Users': 'Utilisateurs',
    'Evaluate Teams': 'Évaluer les équipes',
    'Logout': 'Déconnexion',
    'Admin Workspace': 'Espace administrateur',
    'Committee Workspace': 'Espace comité',
    'Recruiter Workspace': 'Espace recruteur',
    'Admin Panel': 'Panneau administrateur',
    'Submissions Directory': 'Répertoire des soumissions',
    'Add Team': 'Ajouter une équipe',
    'Teams Registered': 'Équipes enregistrées',
    'Total Users': "Nombre total d'utilisateurs",
    'Evaluations Saved': 'Évaluations enregistrées',
    'Projects and Teams': 'Projets et équipes',
    'Add Team/Project': 'Ajouter une équipe / un projet',
    'No teams yet. Add your first project to start evaluation.': "Aucune équipe pour le moment. Ajoutez votre premier projet pour commencer l'évaluation.",
    'Project & Image': 'Projet et image',
    'Team Name': "Nom de l'équipe",
    'Score Summary': 'Résumé des scores',
    'Demo Link': 'Lien de démonstration',
    'Actions': 'Actions',
    'Open demo': 'Ouvrir la démo',
    'No link': 'Aucun lien',
    'Score Audit': 'Audit des scores',
    'Saved Evaluations': 'Évaluations enregistrées',
    'Committee Scores - Phase 1 /45': 'Scores du comité - Phase 1 /45',
    'Recruiter Scores - Phase 2 /55': 'Scores des recruteurs - Phase 2 /55',
    'Team': 'Équipe',
    'Project': 'Projet',
    'Evaluator': 'Évaluateur',
    'Total': 'Total',
    'New Submission': 'Nouvelle soumission',
    'Add Team & Project': 'Ajouter une équipe et un projet',
    'Create the team card used by judges during both evaluation phases.': "Créez la fiche d'équipe utilisée par les jurés pendant les deux phases d'évaluation.",
    'Project Name': 'Nom du projet',
    'Description': 'Description',
    'Project Image': 'Image du projet',
    'Save Team': "Enregistrer l'équipe",
    'Team Card': "Fiche d'équipe",
    'Each team card stores project details, image, demo link, and score summary. Judges will use this information before submitting evaluations.': "Chaque fiche contient les détails du projet, l'image, le lien de démonstration et le résumé des scores. Les jurés utilisent ces informations avant de soumettre leurs évaluations.",
    'Back to dashboard': 'Retour au tableau de bord',
    'Edit Team': "Modifier l'équipe",
    'Update Submission': 'Mettre à jour la soumission',
    'Update team details without changing previously saved evaluations.': "Mettez à jour les informations de l'équipe sans modifier les évaluations déjà enregistrées.",
    'Replace Image': "Remplacer l'image",
    'Save Changes': 'Enregistrer les modifications',
    'Current Image': 'Image actuelle',
    'No image uploaded yet.': "Aucune image n'a encore été importée.",
    'Access Control': "Contrôle d'accès",
    'Manage Evaluators': 'Gérer les évaluateurs',
    'Platform Accounts': 'Comptes de la plateforme',
    'Add User': 'Ajouter un utilisateur',
    'New Account': 'Nouveau compte',
    'Add Evaluator': 'Ajouter un \u00e9valuateur',
    'Create a committee or recruiter account for the scoring workspace.': 'Cr\u00e9ez un compte de comit\u00e9 ou de recruteur pour l\u2019espace de notation.',
    'Full Name': 'Nom complet',
    'Confirm Password': 'Confirmer le mot de passe',
    'Create User': 'Cr\u00e9er l\u2019utilisateur',
    'Protected Admin Account': 'Compte administrateur prot\u00e9g\u00e9',
    'New accounts can only be committee or recruiter users. Admin credentials remain locked.': 'Les nouveaux comptes peuvent uniquement appartenir au comit\u00e9 ou aux recruteurs. Les identifiants administrateur restent verrouill\u00e9s.',
    'Edit User': 'Modifier l\u2019utilisateur',
    'Account Settings': 'Param\u00e8tres du compte',
    'Update evaluator access or assign a new password.': 'Modifiez les acc\u00e8s de l\u2019\u00e9valuateur ou attribuez un nouveau mot de passe.',
    'New Password': 'Nouveau mot de passe',
    'Confirm New Password': 'Confirmer le nouveau mot de passe',
    'Leave blank to keep the current password.': 'Laissez vide pour conserver le mot de passe actuel.',
    'Evaluation History': 'Historique des \u00e9valuations',
    "Changing an evaluator's role keeps the account, while deleting it also removes evaluations linked to that user.": 'Modifier le r\u00f4le conserve le compte, tandis que sa suppression efface aussi les \u00e9valuations associ\u00e9es.',
    'Back to users': 'Retour aux utilisateurs',
    'Back to projects': 'Retour aux projets',
    'Credentials locked': 'Identifiants verrouill\u00e9s',
    'Recruiter / Trainer': 'Recruteur / Formateur',
    'A valid email address is required.': 'Une adresse e-mail valide est obligatoire.',
    'Choose Committee or Recruiter as the user role.': 'Choisissez Comit\u00e9 ou Recruteur comme r\u00f4le.',
    'Password must contain at least 8 characters.': 'Le mot de passe doit contenir au moins 8 caract\u00e8res.',
    'Password confirmation does not match.': 'La confirmation du mot de passe ne correspond pas.',
    'That email address is already in use.': 'Cette adresse e-mail est d\u00e9j\u00e0 utilis\u00e9e.',
    'User': 'Utilisateur',
    'Email': 'E-mail',
    'Role': 'Rôle',
    'Created': 'Créé le',
    'Admin': 'Administrateur',
    'Delete Team': "Supprimer l'équipe",
    'This removes the team and all committee and recruiter evaluations linked to it.': "Cette action supprime l'équipe ainsi que toutes les évaluations du comité et des recruteurs qui lui sont liées.",
    'Cancel': 'Annuler',
    'Evaluate Projects': 'Évaluer les projets',
    'Evaluate Talent Signals': 'Évaluer les profils',
    'Assigned Teams': 'Équipes attribuées',
    'Evaluated': 'Évaluées',
    'Remaining': 'Restantes',
    'No teams are available for evaluation yet.': "Aucune équipe n'est encore disponible pour l'évaluation.",
    'My Phase 1': 'Ma phase 1',
    'My Phase 2': 'Ma phase 2',
    'Max': 'Max',
    'Pending': 'En attente',
    'Saved': 'Enregistré',
    'Evaluate': 'Évaluer',
    'Edit Score': 'Modifier le score',
    'Phase 1 Evaluation': 'Évaluation de la phase 1',
    'Phase 2 Evaluation': 'Évaluation de la phase 2',
    'Committee /45': 'Comité /45',
    'Recruiter /55': 'Recruteur /55',
    'Back to teams': 'Retour aux équipes',
    'Innovation': 'Innovation',
    'Functionalities': 'Fonctionnalités',
    'Technical Quality': 'Qualité technique',
    'UX/UI': 'UX/UI',
    'Question Responses': 'Réponses aux questions',
    'Teamwork': "Travail d'équipe",
    'Documentation': 'Documentation',
    'Presentation Quality': 'Qualité de la présentation',
    'Presentation Duration': 'Durée de la présentation',
    'Save Evaluation': "Enregistrer l'évaluation",
    'Total Score': 'Score total',
    'All criteria must be completed before PHP saves this evaluation.': "Tous les critères doivent être complétés avant l'enregistrement de l'évaluation.",
    'Evaluation saved successfully.': 'Évaluation enregistrée avec succès.',
    'Email and password are required.': "L'adresse e-mail et le mot de passe sont obligatoires.",
    'Invalid email or password.': 'Adresse e-mail ou mot de passe incorrect.',
    'Team name is required.': "Le nom de l'équipe est obligatoire.",
    'Project name is required.': 'Le nom du projet est obligatoire.',
    'Description is required.': 'La description est obligatoire.',
    'Demo link must be a valid URL.': 'Le lien de démonstration doit être une URL valide.',
    'Image upload failed. Please try again.': "L'importation de l'image a échoué. Veuillez réessayer.",
    'Project image must be smaller than 3 MB.': "L'image du projet doit faire moins de 3 Mo.",
    'Project image must be JPG, PNG, GIF, or WEBP.': "L'image du projet doit être au format JPG, PNG, GIF ou WEBP.",
    'Could not save the uploaded image.': "Impossible d'enregistrer l'image importée.",
};

const frenchAttributes = {
    'Edit user': 'Modifier l\u2019utilisateur',
    'Delete user': 'Supprimer l\u2019utilisateur',
    'Delete this user and their saved evaluations?': 'Supprimer cet utilisateur et ses \u00e9valuations enregistr\u00e9es ?',
    'Language switcher': 'Sélecteur de langue',
    'Toggle dark mode': 'Activer ou désactiver le mode sombre',
    'Open navigation': 'Ouvrir la navigation',
    'Workspace navigation': "Navigation de l'espace",
    'Voteko home': 'Accueil Voteko',
    'Search teams...': 'Rechercher des équipes...',
    'Search users...': 'Rechercher des utilisateurs...',
    'Search projects...': 'Rechercher des projets...',
    'Edit team': "Modifier l'équipe",
    'Delete team': "Supprimer l'équipe",
    'Delete this team and its evaluations?': "Supprimer cette équipe et ses évaluations ?",
};

const originalTextNodes = new WeakMap();
const originalAttributes = new WeakMap();
let activeLanguage = 'en';
let languageObserver = null;

function translatePhrase(value, language = activeLanguage) {
    if (language !== 'fr') {
        return value;
    }

    if (frenchText[value]) {
        return frenchText[value];
    }

    const requiredMatch = value.match(/^(.+) is required\.$/);
    if (requiredMatch) {
        return `${translatePhrase(requiredMatch[1], 'fr')} est obligatoire.`;
    }

    const numberMatch = value.match(/^(.+) must be a number\.$/);
    if (numberMatch) {
        return `${translatePhrase(numberMatch[1], 'fr')} doit être un nombre.`;
    }

    const rangeMatch = value.match(/^(.+) must be between 0 and (.+)\.$/);
    if (rangeMatch) {
        return `${translatePhrase(rangeMatch[1], 'fr')} doit être compris entre 0 et ${rangeMatch[2]}.`;
    }

    const deleteMatch = value.match(/^Delete (.+)\?$/);
    if (deleteMatch) {
        return `Supprimer ${deleteMatch[1]} ?`;
    }

    const rankMatch = value.match(/^Rank (\d+)$/);
    if (rankMatch) {
        return `Rang ${rankMatch[1]}`;
    }

    const scoreMatch = value.match(/^(.+) overall score$/);
    if (scoreMatch) {
        return `Score global de ${scoreMatch[1]}`;
    }

    const titleMatch = value.match(/^(.+) \| Voteko$/);
    if (titleMatch) {
        return `${translatePhrase(titleMatch[1], 'fr')} | Voteko`;
    }

    return value;
}

function translateTextNode(node, language) {
    if (node.parentElement?.closest('[data-i18n], script, style, textarea')) {
        return;
    }

    if (!originalTextNodes.has(node)) {
        originalTextNodes.set(node, node.nodeValue);
    }

    const original = originalTextNodes.get(node);
    const trimmed = original.trim();

    if (!trimmed) {
        return;
    }

    const normalized = trimmed.replace(/\s+/g, ' ');
    const leading = original.match(/^\s*/)?.[0] || '';
    const trailing = original.match(/\s*$/)?.[0] || '';
    node.nodeValue = `${leading}${translatePhrase(normalized, language)}${trailing}`;
}

function translateAttributes(element, language) {
    const attributes = ['placeholder', 'aria-label', 'title', 'data-confirm'];

    if (!originalAttributes.has(element)) {
        originalAttributes.set(element, {});
    }

    const originals = originalAttributes.get(element);

    attributes.forEach((attribute) => {
        if (!element.hasAttribute(attribute)) {
            return;
        }

        if (!(attribute in originals)) {
            originals[attribute] = element.getAttribute(attribute);
        }

        const original = originals[attribute];
        const translated = language === 'fr'
            ? (frenchAttributes[original] || translatePhrase(original, 'fr'))
            : original;
        element.setAttribute(attribute, translated);
    });
}

function translateSubtree(root, language) {
    if (root.nodeType !== Node.ELEMENT_NODE) {
        return;
    }

    [root, ...root.querySelectorAll('*')].forEach((element) => {
        translateAttributes(element, language);
    });

    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
    let node = walker.nextNode();

    while (node) {
        translateTextNode(node, language);
        node = walker.nextNode();
    }
}

function setTheme(theme) {
    const isDark = theme === 'dark';
    document.documentElement.classList.toggle('dark', isDark);

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
    });

    localStorage.setItem('voteko-theme', theme);
}

function initTheme() {
    const savedTheme = localStorage.getItem('voteko-theme') || 'light';
    setTheme(savedTheme);

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const nextTheme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
            setTheme(nextTheme);
        });
    });
}

function setLanguage(language) {
    activeLanguage = translations[language] ? language : 'en';

    if (languageObserver) {
        languageObserver.disconnect();
    }

    document.documentElement.lang = activeLanguage;
    localStorage.setItem('voteko-language', activeLanguage);

    document.querySelectorAll('[data-language]').forEach((button) => {
        button.classList.toggle('active', button.dataset.language === activeLanguage);
        button.setAttribute('aria-pressed', button.dataset.language === activeLanguage ? 'true' : 'false');
    });

    document.querySelectorAll('[data-i18n]').forEach((element) => {
        const key = element.dataset.i18n;

        if (translations[activeLanguage][key]) {
            element.textContent = translations[activeLanguage][key];
        }
    });

    translateSubtree(document.body, activeLanguage);

    const originalTitle = document.documentElement.dataset.originalTitle || document.title;
    document.documentElement.dataset.originalTitle = originalTitle;
    document.title = translatePhrase(originalTitle, activeLanguage);

    if (languageObserver) {
        languageObserver.observe(document.body, {
            childList: true,
            subtree: true,
        });
    }
}

function initLanguageSwitcher() {
    const savedLanguage = localStorage.getItem('voteko-language') || 'en';
    setLanguage(savedLanguage);

    document.querySelectorAll('[data-language]').forEach((button) => {
        button.addEventListener('click', () => {
            setLanguage(button.dataset.language);
        });
    });

    languageObserver = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
                if (node.nodeType === Node.TEXT_NODE) {
                    translateTextNode(node, activeLanguage);
                } else if (node.nodeType === Node.ELEMENT_NODE) {
                    translateSubtree(node, activeLanguage);
                }
            });
        });
    });

    languageObserver.observe(document.body, {
        childList: true,
        subtree: true,
    });
}

function initMobileNavigation() {
    const toggle = document.querySelector('[data-nav-toggle]');
    const menu = document.querySelector('[data-nav-menu]');

    if (!toggle || !menu) {
        return;
    }

    toggle.addEventListener('click', () => {
        const isOpen = menu.classList.toggle('open');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            menu.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        });
    });

    // Close menu when clicking outside the nav
    document.addEventListener('click', (event) => {
        if (menu.classList.contains('open') && !menu.contains(event.target) && !toggle.contains(event.target)) {
            menu.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
}

function initSectionNavigation() {
    const links = Array.from(document.querySelectorAll('[data-section-link]'));
    const sections = links
        .map((link) => document.getElementById(link.dataset.sectionLink))
        .filter(Boolean);

    if (!links.length || !sections.length) {
        return;
    }

    const setActiveSection = (sectionId) => {
        links.forEach((link) => {
            const isActive = link.dataset.sectionLink === sectionId;
            link.classList.toggle('active', isActive);

            if (isActive) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    const updateActiveSection = () => {
        const headerHeight = document.querySelector('.site-header')?.offsetHeight || 0;
        const marker = window.scrollY + headerHeight + Math.min(160, window.innerHeight * 0.24);
        let activeSection = sections[0];

        sections.forEach((section) => {
            if (section.offsetTop <= marker) {
                activeSection = section;
            }
        });

        setActiveSection(activeSection.id);
    };

    links.forEach((link) => {
        link.addEventListener('click', (event) => {
            const section = document.getElementById(link.dataset.sectionLink);

            if (!section) {
                return;
            }

            event.preventDefault();
            section.scrollIntoView({
                behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
                block: 'start',
            });
            window.history.replaceState(null, '', `#${section.id}`);
            setActiveSection(section.id);
        });
    });

    let ticking = false;
    const requestUpdate = () => {
        if (ticking) {
            return;
        }

        ticking = true;
        window.requestAnimationFrame(() => {
            updateActiveSection();
            ticking = false;
        });
    };

    window.addEventListener('scroll', requestUpdate, { passive: true });
    window.addEventListener('resize', requestUpdate);

    const initialSection = window.location.hash
        ? document.getElementById(window.location.hash.slice(1))
        : null;

    if (initialSection && sections.includes(initialSection)) {
        setActiveSection(initialSection.id);
    } else {
        updateActiveSection();
    }
}

function initTableSearch() {
    document.querySelectorAll('[data-table-search]').forEach((input) => {
        const target = input.dataset.tableSearch;
        const rows = document.querySelectorAll(`[data-search-row="${target}"]`);

        input.addEventListener('input', () => {
            const term = input.value.trim().toLowerCase();

            rows.forEach((row) => {
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
        });
    });
}

function initDeleteConfirmations() {
    document.querySelectorAll('[data-confirm]').forEach((element) => {
        element.addEventListener('click', (event) => {
            if (!confirm(element.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
}

function initScoreForms() {
    document.querySelectorAll('[data-score-form]').forEach((form) => {
        const inputs = Array.from(form.querySelectorAll('[data-score-input]'));
        const errorBox = form.querySelector('[data-form-error]');
        const totalBox = document.querySelector(`[data-score-total="${form.dataset.scoreForm}"]`);
        const maxTotal = Number(form.dataset.maxTotal || 0);

        function clearFieldError(input) {
            const field = input.closest('[data-score-field]');
            const message = field?.querySelector('[data-score-field-error]');

            field?.classList.remove('has-error');
            input.setAttribute('aria-invalid', 'false');

            if (message) {
                message.hidden = true;
                message.textContent = '';
            }
        }

        function setFieldError(input, error) {
            const field = input.closest('[data-score-field]');
            const message = field?.querySelector('[data-score-field-error]');

            field?.classList.add('has-error');
            input.setAttribute('aria-invalid', 'true');

            if (message) {
                message.hidden = false;
                message.textContent = error;
            }
        }

        function updateSlider(input) {
            const min = Number(input.min || 0);
            const max = Number(input.max || 100);
            const value = Number(input.value || 0);
            const percentage = max > min ? ((value - min) / (max - min)) * 100 : 0;
            const output = input.closest('.score-slider')?.querySelector('[data-score-value] strong');

            input.style.setProperty('--score-progress', `${percentage}%`);

            if (output) {
                output.textContent = value.toFixed(1);
            }
        }

        function updateTotal() {
            const total = inputs.reduce((sum, input) => {
                return sum + (Number(input.value) || 0);
            }, 0);

            if (totalBox) {
                totalBox.textContent = `${total.toFixed(2)} / ${maxTotal}`;
            }
        }

        inputs.forEach((input) => {
            input.addEventListener('input', () => {
                const completedInput = input.closest('[data-score-field]')?.querySelector('[data-score-completed]');

                if (completedInput) {
                    completedInput.value = '1';
                }

                clearFieldError(input);
                updateSlider(input);
                updateTotal();
            });
            updateSlider(input);
        });

        form.addEventListener('submit', (event) => {
            const errors = [];
            let firstInvalidInput = null;

            inputs.forEach((input) => {
                const label = translatePhrase(input.dataset.label || input.name);
                const max = Number(input.max);
                const value = input.value.trim();
                const completed = input.closest('[data-score-field]')?.querySelector('[data-score-completed]')?.value === '1';

                if (!completed || value === '') {
                    const error = activeLanguage === 'fr' ? `${label} est obligatoire.` : `${label} is required.`;
                    errors.push(error);
                    setFieldError(input, error);
                    firstInvalidInput ||= input;
                    return;
                }

                const numberValue = Number(value);

                if (Number.isNaN(numberValue) || numberValue < 0 || numberValue > max) {
                    const error = activeLanguage === 'fr'
                        ? `${label} doit être compris entre 0 et ${max}.`
                        : `${label} must be between 0 and ${max}.`;
                    errors.push(error);
                    setFieldError(input, error);
                    firstInvalidInput ||= input;
                    return;
                }

                clearFieldError(input);
            });

            if (errors.length > 0) {
                event.preventDefault();

                if (errorBox) {
                    errorBox.hidden = false;
                    errorBox.innerHTML = `<ul>${errors.map((error) => `<li>${error}</li>`).join('')}</ul>`;
                }

                firstInvalidInput?.focus();
                firstInvalidInput?.closest('[data-score-field]')?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center',
                });
            }
        });

        updateTotal();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initLanguageSwitcher();
    initMobileNavigation();
    initSectionNavigation();
    initTableSearch();
    initDeleteConfirmations();
    initScoreForms();
});
