<?php
    date_default_timezone_set('Europe/Paris');
    $phone = "06 86 93 14"; 
    $company_name = "FG Destruction";
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demander un Devis | <?php echo $company_name; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600&display=swap');
        
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-heading { font-family: 'Archivo Black', sans-serif; }

        body {
            background-color: #09090b; 
        }

        /* Styles Autocomplétion */
        #adresse-list { 
            position: absolute; 
            z-index: 50; 
            width: 100%; 
            background: #18181b; 
            border: 1px solid #3f3f46;
            border-radius: 0.75rem; 
            max-height: 250px; 
            overflow-y: auto; 
            margin-top: 0.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.8);
        }
        .adresse-item { 
            padding: 12px 16px; 
            cursor: pointer; 
            color: #d4d4d8; 
            border-bottom: 1px solid #27272a; 
            font-size: 0.9rem;
        }
        .adresse-item:last-child { border-bottom: none; }
        .adresse-item:hover { 
            background-color: #eab308; 
            color: #09090b; 
            font-weight: bold;
        }

        .logo-container:hover img {
            transform: scale(1.05) rotate(-2deg);
        }
    </style>
</head>
<body class="text-white flex flex-col min-h-screen">

    <nav class="bg-zinc-950/95 backdrop-blur-md text-white shadow-2xl sticky top-0 z-40 relative border-b-2 border-yellow-500/50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            
            <a href="index.php" class="logo-container flex items-center gap-5 transition-all">
                <img src="img/Image4.png" alt="Logo FG" class="h-12 md:h-16 w-auto transition-all duration-300">
                <div class="flex flex-col">
                    <h1 class="text-xl md:text-3xl font-heading text-yellow-500 tracking-tighter uppercase leading-none">
                        FG <span class="text-white">DESTRUCTION</span>
                    </h1>
                </div>
            </a>

            <div class="hidden lg:flex space-x-10 font-bold text-sm uppercase items-center">
                <a href="index.php" class="hover:text-yellow-500 transition-all py-2">Accueil</a>
                <a href="tarifs.php" class="hover:text-yellow-500 transition-all py-2">Tarifs</a>
                <a href="contact.php" class="bg-yellow-500 text-zinc-950 px-8 py-4 rounded-xl hover:bg-white transition-all font-heading shadow-[0_0_20px_rgba(234,179,8,0.3)]">
                    DEVIS GRATUIT
                </a>
            </div>
        </div>
    </nav>

    <header class="bg-zinc-950 py-16 px-6 text-center relative">
        <div class="relative z-10">
            <h2 class="text-4xl md:text-5xl font-heading uppercase mb-4 tracking-tighter">
                Demande <span class="text-yellow-500">d'Intervention</span>
            </h2>
            <p class="text-zinc-400 max-w-xl mx-auto">
                Remplissez ce formulaire pour recevoir une estimation rapide.
            </p>
        </div>
    </header>

    <section class="max-w-4xl mx-auto px-6 pb-24 w-full relative z-10">
        
        <div class="bg-zinc-900 rounded-[2rem] shadow-2xl border border-white/10 p-8 md:p-12 relative">
            
           <form action="https://formsubmit.co/nolomax21@gmail.com" method="POST" class="space-y-8">
                
                <input type="hidden" name="_subject" value="NOUVEAU DEVIS - FG Destruction">
                <input type="hidden" name="_captcha" value="false">
                <input type="hidden" name="_template" value="table">
                <input type="hidden" name="_next" value="https://ton-site-web.fr/index.php">
                
                <div class="grid md:grid-cols-2 gap-8">
                    <div class="flex flex-col">
                        <label class="font-bold text-xs uppercase text-yellow-500 mb-3 tracking-widest">Nom & Prénom</label>
                        <div class="relative">
                            <i class="fas fa-user absolute left-4 top-4 text-zinc-500"></i>
                            <input type="text" name="nom" required placeholder="Votre nom complet" 
                                   class="w-full bg-zinc-950 text-white border border-zinc-800 p-4 pl-12 rounded-xl outline-none focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 transition shadow-inner">
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <label class="font-bold text-xs uppercase text-yellow-500 mb-3 tracking-widest">Téléphone</label>
                        <div class="relative">
                            <i class="fas fa-phone absolute left-4 top-4 text-zinc-500"></i>
                            <input type="tel" name="tel" required placeholder="06 .." 
                                   class="w-full bg-zinc-950 text-white border border-zinc-800 p-4 pl-12 rounded-xl outline-none focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 transition shadow-inner">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col relative" style="z-index: 40;">
                    <label class="font-bold text-xs uppercase text-yellow-500 mb-3 tracking-widest">Adresse de l'intervention</label>
                    <div class="relative">
                        <i class="fas fa-map-marker-alt absolute left-4 top-4 text-zinc-500"></i>
                        <input type="text" id="adresse" name="adresse" autocomplete="off" required placeholder="Commencez à taper votre adresse..." 
                               class="w-full bg-zinc-950 text-white border border-zinc-800 p-4 pl-12 rounded-xl outline-none focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 transition shadow-inner">
                    </div>
                    <div id="adresse-list" class="shadow-2xl"></div>
                </div>

                <div class="flex flex-col" style="z-index: 10;">
                    <label class="font-bold text-xs uppercase text-yellow-500 mb-3 tracking-widest">Quel est l'insecte ?</label>
                    <div class="relative">
                        <i class="fas fa-bug absolute left-4 top-4 text-zinc-500"></i>
                        <select name="nuisible" class="w-full bg-zinc-950 text-white border border-zinc-800 p-4 pl-12 rounded-xl outline-none focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 transition appearance-none cursor-pointer">
                            <option value="" disabled selected>Choisir dans la liste...</option>
                            <option value="frelon-asiatique">Frelon Asiatique (Pattes Jaunes)</option>
                            <option value="frelon-europeen">Frelon Européen (Tête Rousse)</option>
                            <option value="guepes">Guêpes (Rayures Vives)</option>
                            <option value="inconnu">Autre / Je ne sais pas</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-4 text-zinc-500 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex flex-col">
                    <label class="font-bold text-xs uppercase text-yellow-500 mb-3 tracking-widest">Hauteur approximative</label>
                    <div class="relative">
                        <i class="fas fa-ruler-vertical absolute left-4 top-4 text-zinc-500"></i>
                        <select name="hauteur" class="w-full bg-zinc-950 text-white border border-zinc-800 p-4 pl-12 rounded-xl outline-none focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 transition appearance-none cursor-pointer">
                            <option value="" disabled selected>Choisir la hauteur...</option>
                            <option value="0-3m">0 à 3 mètres (Hauteur d'homme / Haie)</option>
                            <option value="3-10m">3 à 10 mètres (Échelle / Toiture)</option>
                            <option value="10-15m">10 à 15 mètres (Accès difficile)</option>
                            <option value="+15m">Plus de 15 mètres (Nacelle nécessaire)</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-4 text-zinc-500 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex flex-col">
                    <label class="font-bold text-xs uppercase text-yellow-500 mb-3 tracking-widest">Description / Précisions</label>
                    <textarea name="description" rows="3" placeholder="Ex: Le nid est visible sous la toiture, côté jardin..." 
                              class="w-full bg-zinc-950 text-white border border-zinc-800 p-4 rounded-xl outline-none focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 transition shadow-inner"></textarea>
                </div>

                <button type="submit" class="w-full bg-yellow-500 text-zinc-950 font-black py-5 rounded-xl uppercase tracking-widest hover:bg-white hover:scale-[1.02] transition-all shadow-xl shadow-yellow-500/20 text-lg flex items-center justify-center gap-3">
                    <i class="fas fa-paper-plane"></i> Envoyer ma demande
                </button>
                
                <p class="text-center text-xs text-zinc-500 italic mt-4">
                    Vos données personnelles restent confidentielles.
                </p>

            </form>
        </div>
    </section>

    <footer class="bg-zinc-950 py-12 text-center border-t border-yellow-500/20 mt-auto">
        <p class="text-zinc-500 text-xs font-bold uppercase tracking-[0.2em]">&copy; <?php echo date('Y'); ?> - <?php echo $company_name; ?></p>
    </footer>

    <script>
        const inputAdresse = document.getElementById('adresse');
        const listAdresse = document.getElementById('adresse-list');
        inputAdresse.addEventListener('input', function() {
            const query = this.value;
            if (query.length < 5) { listAdresse.innerHTML = ''; return; }
            fetch(`https://api-adresse.data.gouv.fr/search/?q=${encodeURIComponent(query)}&limit=5`)
                .then(r => r.json()).then(data => {
                    listAdresse.innerHTML = '';
                    data.features.forEach(f => {
                        const div = document.createElement('div');
                        div.className = 'adresse-item';
                        div.innerText = f.properties.label;
                        div.onclick = () => { inputAdresse.value = f.properties.label; listAdresse.innerHTML = ''; };
                        listAdresse.appendChild(div);
                    });
                });
        });

        document.addEventListener('click', function(e) {
            if (e.target !== inputAdresse) {
                listAdresse.innerHTML = '';
            }
        });
    </script>
</body>
</html>