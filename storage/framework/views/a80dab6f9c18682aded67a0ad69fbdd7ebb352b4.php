<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Medical Inventory - Hospital Supply Chain Management</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .glass-dark {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(99, 102, 241, 0.5); }
            50% { box-shadow: 0 0 40px rgba(99, 102, 241, 0.8); }
        }
        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }
    </style>
</head>
<body class="antialiased bg-slate-900 text-white font-sans overflow-x-hidden">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 glass-dark border-b border-white/10">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg pulse-glow">
                        <i class="fas fa-heartbeat text-2xl text-white"></i>
                    </div>
                    <div>
                        <span class="text-xl font-bold tracking-tight">Smart<span class="text-cyan-400">Med</span></span>
                        <p class="text-[10px] text-slate-400 uppercase tracking-wider">Inventory System</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center gap-8">
                    <a href="#features" class="text-sm font-medium text-slate-300 hover:text-white transition-colors">Features</a>
                    <a href="#workflow" class="text-sm font-medium text-slate-300 hover:text-white transition-colors">Workflow</a>
                    <a href="#stats" class="text-sm font-medium text-slate-300 hover:text-white transition-colors">Statistics</a>
                    <a href="<?php echo e(route('login')); ?>" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl font-bold text-sm shadow-lg hover:shadow-xl hover:scale-105 transition-all">
                        Login <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
        <!-- Animated Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-indigo-900 to-purple-900"></div>
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-20 left-10 w-72 h-72 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl animate-pulse"></div>
            <div class="absolute top-40 right-10 w-72 h-72 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl animate-pulse delay-1000"></div>
            <div class="absolute bottom-20 left-1/2 w-72 h-72 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl animate-pulse delay-2000"></div>
        </div>

        <div class="container mx-auto px-6 py-20 relative z-10">
            <div class="max-w-6xl mx-auto text-center">
                <!-- Badge -->
                <div class="inline-flex items-center px-4 py-2 rounded-full glass border border-cyan-400/30 text-cyan-300 text-sm font-semibold mb-8 float-animation">
                    <span class="h-2 w-2 rounded-full bg-cyan-400 mr-2 animate-pulse"></span>
                    Next-Generation Healthcare Logistics
                </div>

                <!-- Main Heading -->
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black tracking-tight mb-6 leading-none">
                    Hospital Supply Chain
                    <br>
                    <span class="gradient-text">Reimagined</span>
                </h1>

                <!-- Subheading -->
                <p class="text-xl md:text-2xl text-slate-300 max-w-3xl mx-auto mb-12 leading-relaxed">
                    Comprehensive platform for <span class="text-cyan-400 font-bold">inventory management</span>, 
                    <span class="text-purple-400 font-bold">procurement workflows</span>, and 
                    <span class="text-pink-400 font-bold">predictive analytics</span> — built for modern healthcare facilities.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16">
                    <a href="<?php echo e(route('login')); ?>" class="group px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl font-bold text-lg shadow-2xl hover:shadow-indigo-500/50 hover:scale-105 transition-all flex items-center justify-center gap-3">
                        <i class="fas fa-rocket group-hover:rotate-12 transition-transform"></i>
                        Get Started Now
                    </a>
                    <a href="#features" class="px-8 py-4 glass rounded-xl font-bold text-lg hover:bg-white/20 transition-all flex items-center justify-center gap-3">
                        <i class="fas fa-play-circle"></i>
                        Explore Features
                    </a>
                </div>

                <!-- Stats Row -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto">
                    <div class="glass-dark p-6 rounded-2xl border border-indigo-500/30">
                        <div class="text-4xl font-black text-indigo-400 mb-2">24+</div>
                        <div class="text-sm text-slate-400 uppercase tracking-wider">Features</div>
                    </div>
                    <div class="glass-dark p-6 rounded-2xl border border-purple-500/30">
                        <div class="text-4xl font-black text-purple-400 mb-2">20+</div>
                        <div class="text-sm text-slate-400 uppercase tracking-wider">DB Tables</div>
                    </div>
                    <div class="glass-dark p-6 rounded-2xl border border-cyan-500/30">
                        <div class="text-4xl font-black text-cyan-400 mb-2">4</div>
                        <div class="text-sm text-slate-400 uppercase tracking-wider">User Roles</div>
                    </div>
                    <div class="glass-dark p-6 rounded-2xl border border-pink-500/30">
                        <div class="text-4xl font-black text-pink-400 mb-2">100%</div>
                        <div class="text-sm text-slate-400 uppercase tracking-wider">Premium UI</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
            <i class="fas fa-chevron-down text-slate-400 text-2xl"></i>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="relative py-24 bg-slate-900">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-black mb-4">
                    Powerful <span class="gradient-text">Features</span>
                </h2>
                <p class="text-xl text-slate-400 max-w-2xl mx-auto">
                    Everything you need to manage hospital inventory with precision and efficiency
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
                <!-- Feature Card 1 -->
                <div class="group glass-dark p-8 rounded-2xl border border-white/10 hover:border-indigo-500/50 transition-all hover:scale-105">
                    <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center mb-6 shadow-lg group-hover:shadow-indigo-500/50 transition-all">
                        <i class="fas fa-cubes text-3xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">Smart Inventory</h3>
                    <p class="text-slate-400 leading-relaxed">Real-time tracking with searchable catalog, filters, and detailed item views. Add, consume, and transfer stock with approval workflows.</p>
                </div>

                <!-- Feature Card 2 -->
                <div class="group glass-dark p-8 rounded-2xl border border-white/10 hover:border-purple-500/50 transition-all hover:scale-105">
                    <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center mb-6 shadow-lg group-hover:shadow-purple-500/50 transition-all">
                        <i class="fas fa-shopping-cart text-3xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">Procurement</h3>
                    <p class="text-slate-400 leading-relaxed">Staff requisitions, admin purchase orders, and auto-inventory updates. Complete traceability from request to delivery.</p>
                </div>

                <!-- Feature Card 3 -->
                <div class="group glass-dark p-8 rounded-2xl border border-white/10 hover:border-cyan-500/50 transition-all hover:scale-105">
                    <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center mb-6 shadow-lg group-hover:shadow-cyan-500/50 transition-all">
                        <i class="fas fa-bell text-3xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">Smart Alerts</h3>
                    <p class="text-slate-400 leading-relaxed">Automated notifications for low stock and expiring items. Customizable thresholds and predictive forecasting.</p>
                </div>

                <!-- Feature Card 4 -->
                <div class="group glass-dark p-8 rounded-2xl border border-white/10 hover:border-amber-500/50 transition-all hover:scale-105">
                    <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center mb-6 shadow-lg group-hover:shadow-amber-500/50 transition-all">
                        <i class="fas fa-chart-line text-3xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">Analytics</h3>
                    <p class="text-slate-400 leading-relaxed">Beautiful dashboards with Chart.js visualizations. Track consumption trends, costs, and supplier performance.</p>
                </div>

                <!-- Feature Card 5 -->
                <div class="group glass-dark p-8 rounded-2xl border border-white/10 hover:border-red-500/50 transition-all hover:scale-105">
                    <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-red-500 to-rose-600 flex items-center justify-center mb-6 shadow-lg group-hover:shadow-red-500/50 transition-all">
                        <i class="fas fa-exclamation-triangle text-3xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">Crisis Management</h3>
                    <p class="text-slate-400 leading-relaxed">Emergency panel for critical situations. Dedicated red-themed UI for rapid response and supply prioritization.</p>
                </div>

                <!-- Feature Card 6 -->
                <div class="group glass-dark p-8 rounded-2xl border border-white/10 hover:border-emerald-500/50 transition-all hover:scale-105">
                    <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center mb-6 shadow-lg group-hover:shadow-emerald-500/50 transition-all">
                        <i class="fas fa-users text-3xl text-white"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3">RBAC</h3>
                    <p class="text-slate-400 leading-relaxed">Role-based access control with 4 user types. Granular permissions for SuperAdmin, Admin, Staff, and Suppliers.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Workflow Section -->
    <section id="workflow" class="relative py-24 bg-gradient-to-b from-slate-900 to-slate-800">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-black mb-4">
                    Procurement <span class="gradient-text">Workflow</span>
                </h2>
                <p class="text-xl text-slate-400 max-w-2xl mx-auto">
                    From staff requisition to automatic inventory updates
                </p>
            </div>

            <div class="max-w-5xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <!-- Step 1 -->
                    <div class="relative">
                        <div class="glass-dark p-6 rounded-2xl border-2 border-purple-500/50 text-center">
                            <div class="h-16 w-16 rounded-full bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center mx-auto mb-4 text-2xl font-black">1</div>
                            <h4 class="font-bold mb-2">Staff Request</h4>
                            <p class="text-sm text-slate-400">Submit requisition with priority</p>
                        </div>
                        <div class="hidden md:block absolute top-1/2 -right-3 transform -translate-y-1/2">
                            <i class="fas fa-arrow-right text-purple-500 text-2xl"></i>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="relative">
                        <div class="glass-dark p-6 rounded-2xl border-2 border-indigo-500/50 text-center">
                            <div class="h-16 w-16 rounded-full bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center mx-auto mb-4 text-2xl font-black">2</div>
                            <h4 class="font-bold mb-2">Admin Approval</h4>
                            <p class="text-sm text-slate-400">Review and approve request</p>
                        </div>
                        <div class="hidden md:block absolute top-1/2 -right-3 transform -translate-y-1/2">
                            <i class="fas fa-arrow-right text-indigo-500 text-2xl"></i>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="relative">
                        <div class="glass-dark p-6 rounded-2xl border-2 border-cyan-500/50 text-center">
                            <div class="h-16 w-16 rounded-full bg-gradient-to-br from-cyan-500 to-teal-600 flex items-center justify-center mx-auto mb-4 text-2xl font-black">3</div>
                            <h4 class="font-bold mb-2">Create PO</h4>
                            <p class="text-sm text-slate-400">Generate purchase order</p>
                        </div>
                        <div class="hidden md:block absolute top-1/2 -right-3 transform -translate-y-1/2">
                            <i class="fas fa-arrow-right text-cyan-500 text-2xl"></i>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="glass-dark p-6 rounded-2xl border-2 border-emerald-500/50 text-center">
                        <div class="h-16 w-16 rounded-full bg-gradient-to-br from-emerald-500 to-green-600 flex items-center justify-center mx-auto mb-4 text-2xl font-black">4</div>
                        <h4 class="font-bold mb-2">Auto-Update</h4>
                        <p class="text-sm text-slate-400">Inventory increments</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section id="stats" class="relative py-24 bg-slate-900">
        <div class="container mx-auto px-6">
            <div class="max-w-6xl mx-auto glass-dark p-12 rounded-3xl border border-white/10">
                <div class="text-center mb-12">
                    <h2 class="text-4xl md:text-5xl font-black mb-4">
                        Built for <span class="gradient-text">Scale</span>
                    </h2>
                    <p class="text-xl text-slate-400">
                        Comprehensive platform trusted by modern healthcare facilities
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="text-5xl font-black mb-2 bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">24+</div>
                        <div class="text-slate-400 font-semibold">Major Features</div>
                        <div class="text-xs text-slate-500 mt-1">Across 5 phases</div>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl font-black mb-2 bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent">20+</div>
                        <div class="text-slate-400 font-semibold">Database Tables</div>
                        <div class="text-xs text-slate-500 mt-1">Optimized schema</div>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl font-black mb-2 bg-gradient-to-r from-pink-400 to-rose-400 bg-clip-text text-transparent">4</div>
                        <div class="text-slate-400 font-semibold">User Roles</div>
                        <div class="text-xs text-slate-500 mt-1">Granular RBAC</div>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl font-black mb-2 bg-gradient-to-r from-amber-400 to-orange-400 bg-clip-text text-transparent">2</div>
                        <div class="text-slate-400 font-semibold">Languages</div>
                        <div class="text-xs text-slate-500 mt-1">EN & Bengali</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="relative py-24 bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-900">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 left-0 w-96 h-96 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl animate-pulse delay-1000"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-4xl md:text-6xl font-black mb-6">
                    Ready to Transform Your <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-300 to-pink-300">Hospital Logistics?</span>
                </h2>
                <p class="text-xl text-indigo-200 mb-12 max-w-2xl mx-auto">
                    Join modern healthcare facilities using Smart Medical Inventory to optimize supply chain management
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="<?php echo e(route('login')); ?>" class="px-10 py-5 bg-white text-indigo-600 rounded-xl font-bold text-lg shadow-2xl hover:shadow-white/20 hover:scale-105 transition-all">
                        <i class="fas fa-rocket mr-2"></i> Get Started Free
                    </a>
                    <a href="#features" class="px-10 py-5 glass rounded-xl font-bold text-lg hover:bg-white/20 transition-all">
                        <i class="fas fa-info-circle mr-2"></i> Learn More
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-950 border-t border-white/10 py-12">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                            <i class="fas fa-heartbeat text-xl text-white"></i>
                        </div>
                        <span class="text-lg font-bold">Smart<span class="text-cyan-400">Med</span></span>
                    </div>
                    <p class="text-sm text-slate-400">Next-generation hospital supply chain management platform.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Product</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="#features" class="hover:text-white transition-colors">Features</a></li>
                        <li><a href="#workflow" class="hover:text-white transition-colors">Workflow</a></li>
                        <li><a href="#stats" class="hover:text-white transition-colors">Statistics</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Resources</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="<?php echo e(route('login')); ?>" class="hover:text-white transition-colors">Login</a></li>
                        <li><a href="<?php echo e(route('register')); ?>" class="hover:text-white transition-colors">Register</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Technology</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li>Laravel 9</li>
                        <li>Tailwind CSS v3</li>
                        <li>Alpine.js</li>
                        <li>Chart.js</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10 pt-8 text-center text-sm text-slate-400">
                <p>&copy; <?php echo e(date('Y')); ?> Smart Medical Inventory. Built with ❤️ for modern healthcare facilities.</p>
            </div>
        </div>
    </footer>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\smartmedicalinventory\resources\views/welcome.blade.php ENDPATH**/ ?>