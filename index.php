<?php
session_start();
// Redirect if already logged in → avoids showing homepage to authenticated users.
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B-Box | Secure Digital Balikbayan Logistics</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .brand-bg { background-color: #4884f0; }
        .brand-text { color: #4884f0; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-white text-gray-800 font-sans">

    <nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 brand-bg rounded-lg flex items-center justify-center shadow-lg">
                    <span class="text-white font-black text-xl">B</span>
                </div>
                <span class="text-2xl font-black brand-text tracking-tighter uppercase">B-Box</span>
            </div>
            
            <div class="hidden md:flex items-center gap-10 font-semibold text-gray-600">
                <a href="#" class="hover:brand-text transition-colors">Home</a>
                <a href="#features" class="hover:brand-text transition-colors">System Features</a>
                <a href="#solutions" class="hover:brand-text transition-colors">Our Solutions</a>
            </div>

            <div class="flex items-center gap-4">
                <a href="login.php" class="px-6 py-2.5 font-bold brand-text hover:bg-blue-50 rounded-xl transition-all">Login</a>
                <a href="register.php" class="px-6 py-2.5 brand-bg text-white font-bold rounded-xl shadow-lg hover:opacity-90 transition-all">
                    Register
                </a>
            </div>
        </div>
    </nav>

    <section class="relative pt-12 pb-32 overflow-hidden bg-white">
        <div class="absolute inset-0 z-0 opacity-[0.03] pointer-events-none" 
             style="background-image: radial-gradient(#4884f0 1px, transparent 1px); background-size: 30px 30px;"></div>

        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center relative z-10">
            <div class="py-12 pr-4">
                <span class="inline-block px-4 py-1.5 brand-bg/10 brand-text rounded-full text-sm font-bold mb-6">
                    🇵🇭 Securing the OFW Connection
                </span>
                <h1 class="text-5xl md:text-6xl font-black text-slate-900 leading-[1.1] mb-6">
                    No more lost boxes. <br>
                    <span class="brand-text">Just peace of mind.</span>
                </h1>
                <p class="text-lg text-gray-500 mb-10 max-w-lg leading-relaxed">
                    B-Box solves the transparency gap in Balikbayan logistics. From secure authentication to real-time status alerts, we ensure your hard-earned gifts reach home safely.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="register.php" class="px-8 py-4 brand-bg text-white font-bold rounded-2xl text-lg shadow-xl shadow-blue-200 hover:-translate-y-1 transition-all">
                        Start Tracking Now
                    </a>
                    <a href="login.php" class="px-8 py-4 bg-slate-50 text-slate-700 font-bold rounded-2xl text-lg border border-slate-100 hover:bg-slate-100 transition-all">
                        Track Existing Box
                    </a>
                </div>
            </div>

            <div class="relative flex justify-center items-center overflow-hidden rounded-3xl">
                <div class="w-full h-full scale-100 md:scale-110 lg:scale-125 transform transition-transform duration-700 hover:scale-105">
                    <img src="indexphoto.jpg" 
                         alt="Logistics Illustration" 
                         class="w-full h-auto block"
                         style="mix-blend-mode: multiply; filter: contrast(1.05);">
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-black text-slate-900 mb-4">Core System Features</h2>
                <p class="text-gray-500">Built to handle the unique challenges of Philippine logistics.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <div class="text-3xl mb-4">🛡️</div>
                    <h3 class="text-xl font-bold mb-3">Secure Authentication</h3>
                    <p class="text-gray-500 text-sm">Authorized access only for OFWs and logistics partners to protect sensitive shipment data.</p>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <div class="text-3xl mb-4">📍</div>
                    <h3 class="text-xl font-bold mb-3">Real-Time Monitoring</h3>
                    <p class="text-gray-500 text-sm">Instant status updates: "In Transit," "Arrived at Port," or "Delivered."</p>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <div class="text-3xl mb-4">📄</div>
                    <h3 class="text-xl font-bold mb-3">Digital Receipts</h3>
                    <p class="text-gray-500 text-sm">Generate QR-ready printable summaries of your transaction and itemized inventory.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="solutions" class="py-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl font-black text-slate-900 mb-8">Solving the Gaps in Local Logistics</h2>
                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold">1</div>
                            <div>
                                <h4 class="font-bold text-lg">Anti-Abandonment System</h4>
                                <p class="text-gray-500">We verify payments between foreign agents and local partners to prevent boxes from being stranded at the port.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold">2</div>
                            <div>
                                <h4 class="font-bold text-lg">Verified Forwarder Network</h4>
                                <p class="text-gray-500">Access ratings and accreditation checks to avoid fraudulent "fly-by-night" forwarders.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold">3</div>
                            <div>
                                <h4 class="font-bold text-lg">Condition Reporting</h4>
                                <p class="text-gray-500">Integrated packing guidelines and checkpoint inspections to reduce damaged or missing items.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-900 p-10 rounded-[3rem] text-white">
                    <h3 class="text-2xl font-bold mb-6">Target Users</h3>
                    <ul class="space-y-4">
                        <li class="flex items-center gap-3">
                            <span class="w-2 h-2 brand-bg rounded-full"></span>
                            <span><strong>OFWs:</strong> Organize and track from abroad.</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="w-2 h-2 brand-bg rounded-full"></span>
                            <span><strong>Logistics Companies:</strong> Reduce errors and build trust.</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="w-2 h-2 brand-bg rounded-full"></span>
                            <span><strong>PH Families:</strong> Real-time alerts for incoming love.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-slate-900 text-white py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="text-slate-400 mb-4 italic">"Providing digital peace of mind for every box sent across the miles."</p>
            <div class="text-sm text-slate-500">
                &copy; <?php echo date("Y"); ?> B-Box Logistics. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>