<?php
    date_default_timezone_set('Europe/Paris');
    $phone = "06 00 00 00 00";
    $company_name = "FG Frelons & Guêpes";
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarifs & Zones | <?php echo $company_name; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600&display=swap');
        
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-heading { font-family: 'Archivo Black', sans-serif; }

        body {
            background-color: #09090b;
        }

        @keyframes pulse-ring {
            0% { transform: scale(0.98); box-shadow: 0 0 0 0 rgba(234, 179, 8, 0.4); }
            70% { transform: scale(1.02); box-shadow: 0 0 0 20px rgba(234, 179, 8, 0); }
            100% { transform: scale(0.98); box-shadow: 0 0 0 0 rgba(234, 179, 8, 0); }
        }
        .pulse-zone {
            animation: pulse-ring 3s infinite;
        }
    </style>
</head>
<body class="text-white flex flex-col min-h-screen">

    <nav class="bg-zinc-950/95 backdrop-blur-md text-white shadow-2xl sticky top-0 z-50 relative border-b-2 border-yellow-500/50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            
            <a href="index.php" class="logo-container flex items-center gap-5 transition-all">
                <img src="img/Image6.png" alt="Logo FG" class="h-12 md:h-16 w-auto transition-all duration-300">
                <div class="flex flex-col">
                    <h1 class="text-xl md:text-3xl font-heading text-yellow-500 tracking-tighter uppercase leading-none">
                        FG <span class="text-white">DESTRUCTION</span>
                    </h1>
                </div>
            </a>

            <div class="hidden lg:flex space-x-10 font-bold text-sm uppercase items-center">
                <a href="index.php" class="hover:text-yellow-500 transition-all border-b-2 border-transparent hover:border-yellow-500 py-2">Accueil</a>
                <a href="tarifs.php" class="hover:text-yellow-500 transition-all border-b-2 border-transparent hover:border-yellow-500 py-2">Tarifs</a>
                <a href="contact.php" class="bg-yellow-500 text-zinc-950 px-6 py-3 rounded-xl hover:bg-white transition-all font-heading shadow-[0_0_20px_rgba(234,179,8,0.3)]">
                    DEVIS GRATUIT
                </a>
            </div>
        </div>
    </nav>

    <header class="bg-zinc-950 py-16 px-6 text-center relative">
        <div class="relative z-10">
            <h2 class="text-4xl md:text-5xl font-heading uppercase mb-4 tracking-tighter">
                Grille <span class="text-yellow-500">Tarifaire</span>
            </h2>
            <p class="text-zinc-400 max-w-xl mx-auto">
                Transparence totale. Nos tarifs sont adaptés à la difficulté d'accès et à la distance.
            </p>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-6 py-12 w-full grid lg:grid-cols-2 gap-20 items-start">

        <div>
            <div class="flex items-center gap-3 mb-8 border-b border-white/10 pb-4 h-16">
                <i class="fas fa-ruler-vertical text-yellow-500 text-2xl"></i>
                <h3 class="text-3xl font-heading uppercase">Destruction Nid</h3>
            </div>

            <div class="mb-8 p-5 rounded-xl border border-yellow-500/30 bg-yellow-500/10 flex items-start gap-4">
                <i class="fas fa-info-circle text-yellow-500 text-2xl mt-1"></i>
                <div>
                    <h4 class="font-bold text-white uppercase text-sm mb-1">Information importante</h4>
                    <p class="text-sm text-zinc-300 leading-relaxed">
                        Les tarifs ci-dessous incluent la destruction et la sécurisation. 
                        <br><span class="text-white font-bold underline decoration-yellow-500">L'enlèvement du nid n'est pas inclus</span> (supplément sur demande).
                    </p>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl shadow-2xl border border-white/10 bg-zinc-900">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-yellow-500 text-zinc-950">
                            <th class="p-5 font-black uppercase text-sm">Hauteur du nid</th>
                            <th class="p-5 font-black uppercase text-sm text-right">Tarif TTC *</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        
                        <tr class="hover:bg-white/5 transition group">
                            <td class="p-5">
                                <span class="font-bold text-lg text-white block mb-1">0 à 3 mètres</span>
                                <span class="text-xs text-zinc-500 uppercase tracking-wider">Hauteur d'homme / Haie</span>
                            </td>
                            <td class="p-5 text-right">
                                <div class="text-[10px] text-zinc-400 uppercase">À partir de</div>
                                <div class="text-2xl font-black text-yellow-500 group-hover:scale-110 transition-transform origin-right">90 €</div>
                            </td>
                        </tr>

                        <tr class="hover:bg-white/5 transition group">
                            <td class="p-5">
                                <span class="font-bold text-lg text-white block mb-1">3 à 10 mètres</span>
                                <span class="text-xs text-zinc-500 uppercase tracking-wider"></span>
                            </td>
                            <td class="p-5 text-right">
                                <div class="text-[10px] text-zinc-400 uppercase">À partir de</div>
                                <div class="text-2xl font-black text-yellow-500 group-hover:scale-110 transition-transform origin-right">120 €</div>
                            </td>
                        </tr>

                        <tr class="hover:bg-white/5 transition group">
                            <td class="p-5">
                                <span class="font-bold text-lg text-white block mb-1">10 à 15 mètres</span>
                                <span class="text-xs text-zinc-500 uppercase tracking-wider"></span>
                            </td>
                            <td class="p-5 text-right">
                                <div class="text-[10px] text-zinc-400 uppercase">À partir de</div>
                                <div class="text-2xl font-black text-yellow-500 group-hover:scale-110 transition-transform origin-right">150 €</div>
                            </td>
                        </tr>

                        <tr class="hover:bg-white/5 transition group">
                            <td class="p-5">
                                <span class="font-bold text-lg text-white block mb-1">Plus de 15 mètres</span>
                                <span class="text-xs text-zinc-500 uppercase tracking-wider"></span>
                            </td>
                            <td class="p-5 text-right">
                                <div class="text-[10px] text-zinc-400 uppercase">Tarification spéciale</div>
                                <div class="text-xl font-black text-zinc-300 italic group-hover:text-yellow-500 transition-colors origin-right">SUR DEVIS</div>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
            <p class="mt-4 text-xs text-zinc-500 italic">* Tarifs indicatifs pouvant varier selon la complexité.</p>
        </div>

        <div class="flex flex-col items-center justify-center">
            <div class="flex items-center gap-3 mb-8 border-b border-white/10 pb-4 h-16 w-full">
                <i class="fas fa-map-marker-alt text-yellow-500 text-2xl"></i>
                <h3 class="text-3xl font-heading uppercase">Frais de Déplacement</h3>
            </div>

            <div class="relative w-[22rem] h-[22rem] flex items-center justify-center mb-8">
                
                <div class="absolute inset-0 rounded-full border-2 border-dashed border-zinc-600 bg-zinc-900/30 flex items-start justify-center pt-6">
                    <span class="bg-zinc-950 text-zinc-300 border border-zinc-600 px-3 py-1 rounded-full text-xs font-bold uppercase mt-1">
                        Hors Agglo : 0.50€ / km
                    </span>
                </div>

                <div class="absolute w-[13rem] h-[13rem] rounded-full bg-yellow-500 shadow-[0_0_40px_rgba(234,179,8,0.5)] flex flex-col items-center justify-center z-20 text-zinc-950 border-4 border-black pulse-zone">
                    <i class="fas fa-city text-3xl mb-2"></i>
                    <span class="font-black text-base uppercase leading-tight text-center">DIJON<br>& AGGLO</span>
                    <span class="text-xs font-bold bg-black text-yellow-500 px-3 py-1 rounded-full mt-2">INCLUS</span>
                </div>
            </div>

            <div class="w-full bg-zinc-900 rounded-xl p-6 border border-white/10">
                <div class="flex items-center justify-between mb-4 border-b border-white/5 pb-2">
                    <span class="font-bold text-white"><i class="fas fa-check-circle text-yellow-500 mr-2"></i>Dijon & Agglomération</span>
                    <span class="text-green-500 font-bold uppercase">Inclus</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="font-bold text-zinc-300"><i class="fas fa-road text-zinc-500 mr-2"></i>Hors Agglomération</span>
                    <span class="text-zinc-300 font-bold text-sm">0.50€ / km</span>
                </div>
            </div>
            
            <p class="mt-4 text-xs text-zinc-500 italic text-center">Le kilométrage est calculé aller-retour depuis notre siège à Dijon.</p>

        </div>
    </div>

    <div class="max-w-4xl mx-auto px-6 pb-20 w-full text-center">
        <div class="bg-gradient-to-r from-yellow-600 to-yellow-500 rounded-2xl p-1">
            <div class="bg-zinc-950 rounded-xl p-8">
                <h3 class="text-white font-heading text-2xl md:text-3xl mb-4 uppercase">Besoin d'une estimation ?</h3>
                <p class="text-zinc-400 mb-8">Appelez-nous pour confirmer la hauteur et votre zone géographique précise.</p>
                <div class="flex flex-col md:flex-row gap-4 justify-center">
                    <a href="tel:<?php echo $phone; ?>" class="bg-yellow-500 text-zinc-950 px-8 py-3 rounded-xl font-heading hover:bg-white transition-colors">
                        <i class="fas fa-phone mr-2"></i> <?php echo $phone; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-zinc-950 py-12 text-center border-t border-yellow-500/20 mt-auto">
        <p class="text-zinc-500 text-xs font-bold uppercase tracking-[0.2em]">&copy; <?php echo date('Y'); ?> - <?php echo $company_name; ?></p>
    </footer>

</body>
</html>