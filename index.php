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
    <title><?php echo $company_name; ?> | Spécialiste Frelons & Guêpes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600&display=swap');
        
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-heading { font-family: 'Archivo Black', sans-serif; }

        body {
            background-color: #09090b; 
        }

        /* Animation subtile pour le logo */
        .logo-container:hover img {
            transform: scale(1.05) rotate(-2deg);
        }
    </style>
</head>
<body class="text-white">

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

    <header class="relative bg-zinc-950 text-white py-32 px-6 overflow-hidden z-10">
        <div class="absolute inset-0 z-0">
            <img src="img/Image5.webp" alt="Gros plan nid" class="w-full h-full object-cover opacity-50">
            <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-zinc-950/80"></div>
        </div>
        
        <div class="relative z-10 max-w-5xl mx-auto text-center">
            <span class="inline-block border-2 border-yellow-500 text-yellow-500 px-6 py-2 rounded-full font-black text-sm uppercase mb-8 tracking-widest bg-yellow-500/10">
                INTERVENTION 24H/24 - 7J/7
            </span>
            <h2 class="text-5xl md:text-8xl font-heading mb-8 leading-none uppercase tracking-tighter">
                DESTRUCTION DE <br><span class="text-yellow-500">NIDS DE FRELONS</span>
            </h2>
            <p class="text-xl md:text-3xl mb-12 text-zinc-300 max-w-4xl mx-auto font-medium leading-tight">
                Éradication garantie de vos nids de frelons et guêpes par un professionnel agréé.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="contact.php" class="bg-white text-zinc-950 px-12 py-6 rounded-2xl text-2xl font-heading hover:bg-yellow-500 transition-all shadow-2xl flex items-center justify-center gap-4 uppercase">
                    Demander un devis
                </a>
            </div>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-6 -mt-16 relative z-20">
        <div class="bg-zinc-900/90 backdrop-blur-xl rounded-3xl shadow-[0_30px_60px_rgba(0,0,0,0.6)] border-2 border-yellow-500/30 flex flex-col md:flex-row items-center p-6">
            <div class="p-6 flex-1 text-center md:text-left">
                <div class="flex items-center justify-center md:justify-start space-x-3 text-red-500 mb-2">
                    <span class="relative flex h-4 w-4">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-4 w-4 bg-red-600"></span>
                    </span>
                    <span class="font-black uppercase text-sm tracking-[0.2em]">Urgence Immédiate</span>
                </div>
                <h3 class="text-3xl font-heading text-white uppercase tracking-tight">Besoin d'un technicien ?</h3>
            </div>
            <div class="w-full md:w-auto p-4">
                <a href="tel:<?php echo $phone; ?>" class="bg-yellow-500 text-zinc-950 text-2xl font-heading px-10 py-5 rounded-2xl flex items-center justify-center hover:bg-white transition-all shadow-xl">
                    <i class="fas fa-phone-alt mr-3"></i> <?php echo $phone; ?>
                </a>
            </div>
        </div>
    </section>

    <section id="services" class="pt-24 pb-40 relative z-10">
        <div class="max-w-7xl mx-auto px-6 text-center">

            <div class="mb-24 flex justify-center">
                <div class="inline-flex items-center gap-6 bg-zinc-900/80 border border-white/10 px-8 py-4 rounded-2xl shadow-lg backdrop-blur-sm hover:border-yellow-500/50 transition duration-500">
                    <img src="img/Image5.png" alt="Certification Professionnelle" class="h-20 w-auto object-contain drop-shadow-lg">
                    <div class="text-left border-l border-zinc-700 pl-6">
                        <h4 class="text-yellow-500 font-heading text-xl uppercase leading-none mb-1">Entreprise Agréée</h4>
                        <p class="text-zinc-400 text-sm font-medium">Intervention certifiée & respectueuse <br>des normes environnementales.</p>
                    </div>
                </div>
            </div>

            <h2 class="text-5xl md:text-7xl font-heading uppercase mb-24 tracking-tighter text-white">
                IDENTIFIER <span class="text-yellow-500 italic">L'INSECTE</span>
            </h2>
            
            <div class="grid md:grid-cols-3 gap-12">
                <div class="bg-zinc-900/50 backdrop-blur-sm p-8 rounded-[2.5rem] shadow-2xl border-2 border-white/5 hover:border-yellow-500/50 transition-all duration-500 group">
                    <div class="overflow-hidden rounded-[2rem] mb-8 h-72 w-full relative border-2 border-white/10">
                        <img src="img/Image1.jpeg" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Frelon Asiatique">
                        <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-transparent opacity-60"></div>
                        <div class="absolute bottom-5 left-5 bg-yellow-500 text-black text-xs font-black px-4 py-2 rounded-full shadow-xl uppercase">
                            Pattes Jaunes
                        </div>
                    </div>
                    <h4 class="font-heading text-3xl mb-4 uppercase text-white">Asiatique</h4>
                    <p class="text-zinc-400 text-lg">Plus sombre, pattes jaunes. <span class="text-yellow-500 font-bold italic">Espèce invasive et dangereuse.</span></p>
                </div>
                
                <div class="bg-zinc-900/50 backdrop-blur-sm p-8 rounded-[2.5rem] shadow-2xl border-2 border-white/5 hover:border-yellow-500/50 transition-all duration-500 group">
                    <div class="overflow-hidden rounded-[2rem] mb-8 h-72 w-full relative border-2 border-white/10">
                        <img src="img/Image2.jpg" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Guêpe">
                        <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-transparent opacity-60"></div>
                        <div class="absolute bottom-5 left-5 bg-yellow-400 text-black text-xs font-black px-4 py-2 rounded-full shadow-xl uppercase">
                            Rayures Vives
                        </div>
                    </div>
                    <h4 class="font-heading text-3xl mb-4 uppercase text-white">Guêpes</h4>
                    <p class="text-zinc-400 text-lg">Jaune et noir très vif. <span class="text-yellow-500 font-bold italic">Nids souvent cachés dans les parois.</span></p>
                </div>
                
                <div class="bg-zinc-900/50 backdrop-blur-sm p-8 rounded-[2.5rem] shadow-2xl border-2 border-white/5 hover:border-yellow-500/50 transition-all duration-500 group">
                    <div class="overflow-hidden rounded-[2rem] mb-8 h-72 w-full relative border-2 border-white/10">
                        <img src="img/Image3.jpg" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="Frelon Européen">
                        <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-transparent opacity-60"></div>
                        <div class="absolute bottom-5 left-5 bg-red-600 text-white text-xs font-black px-4 py-2 rounded-full shadow-xl uppercase">
                            Tête Rousse
                        </div>
                    </div>
                    <h4 class="font-heading text-3xl mb-4 uppercase text-white">Européen</h4>
                    <p class="text-zinc-400 text-lg">Plus gros, tête rousse. <span class="text-yellow-500 font-bold italic">Impressionnant mais moins agressif.</span></p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-zinc-950 py-24 text-center border-t-2 border-yellow-500/30 relative z-10">
        <div class="max-w-4xl mx-auto px-6">
            <div class="flex flex-col items-center gap-6 mb-12">
                <img src="img/Image4.png" alt="Logo FG Footer" class="h-24 w-auto grayscale hover:grayscale-0 transition-all">
                <h2 class="text-white font-heading text-4xl uppercase tracking-tighter"><?php echo $company_name; ?></h2>
            </div>
            <p class="text-zinc-500 text-xs font-bold uppercase tracking-[0.5em]">&copy; <?php echo date('Y'); ?> - Élite Désinsectisation</p>
        </div>
    </footer>
</body>
</html>