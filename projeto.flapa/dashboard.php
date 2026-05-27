<?php
// Arquivo: dashboard.php
// Página completa do dashboard, conectada à sua API em api/dashboard.php
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FLAPA Engenharia</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Configuração do Tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'senai-blue': '#00529C',
                        'flapa-dark-blue': '#1A202C',
                        'flapa-red': '#E53E3E',
                        'background-light': '#F8FAFC',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tabler Icons -->
    <script src="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/dist/tabler-icons.min.js"></script>
    <!-- React e ReactDOM -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
    <!-- Babel -->
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    <style>
        .icon { stroke-width: 1.5; }
        /* Animação de carregamento (esqueleto) */
        .skeleton-box {
            background-color: #e2e8f0; /* gray-300 */
            border-radius: 0.5rem;
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse {
            50% { opacity: .5; }
        }
    </style>
</head>
<body class="bg-background-light font-sans">

    <div id="root"></div>

    <script type="text/babel">
        const { useState, useEffect } = React;

        const DashboardCard = ({ title, value, icon, description, color, loading }) => (
            <div className="bg-white p-6 rounded-xl shadow-lg transition-transform duration-300 transform hover:scale-105">
                <div className="flex items-center justify-between mb-4">
                    <h3 className="text-sm font-semibold text-gray-500 uppercase">{title}</h3>
                    <div className={`w-10 h-10 flex items-center justify-center rounded-full bg-opacity-20 ${color}`}>
                        {icon}
                    </div>
                </div>
                {loading ? (
                    <div className="h-9 w-20 skeleton-box"></div>
                ) : (
                    <p className="text-4xl font-bold text-gray-900 mb-2">{value}</p>
                )}
                <p className="text-gray-500 text-sm">{description}</p>
            </div>
        );

        const RecentRegistrations = ({ registrations, loading }) => (
            <div className="bg-white p-6 rounded-xl shadow-lg col-span-1">
                <h3 className="text-xl font-bold text-gray-800 mb-4">Inscrições Recentes</h3>
                {loading ? (
                    <div className="space-y-4">
                        {[...Array(3)].map((_, i) => (
                            <div key={i} className="flex items-center space-x-3">
                                <div className="w-2 h-2 bg-gray-300 rounded-full flex-shrink-0"></div>
                                <div className="flex-1 space-y-2">
                                    <div className="h-4 skeleton-box w-3/4"></div>
                                    <div className="h-3 skeleton-box w-1/2"></div>
                                </div>
                            </div>
                        ))}
                    </div>
                ) : (
                    <ul className="space-y-4">
                        {registrations.length > 0 ? (
                            registrations.map((reg, index) => (
                                <li key={index} className="flex items-center space-x-3">
                                    <span className="w-2 h-2 bg-senai-blue rounded-full flex-shrink-0 mt-1"></span>
                                    <div>
                                        <p className="text-gray-800 font-medium">{reg.name}</p>
                                        <p className="text-gray-500 text-sm">{reg.date}</p>
                                    </div>
                                </li>
                            ))
                        ) : (
                            <p className="text-gray-500 text-center">Nenhuma inscrição recente.</p>
                        )}
                    </ul>
                )}
            </div>
        );

        const Navbar = () => (
            <nav className="bg-white shadow-md p-4 flex items-center justify-between">
                <div className="flex items-center space-x-4">
                    <img src="https://placehold.co/40x40/00529C/FFFFFF?text=FE" alt="Logo Flapa Engenharia" className="rounded-full" />
                    <span className="text-2xl font-bold text-flapa-dark-blue">Dashboard</span>
                </div>
                <a href="index.php" className="bg-flapa-red text-white font-bold py-2 px-4 rounded-lg shadow-md hover:bg-red-700 transition-colors duration-300">
                    Sair
                </a>
            </nav>
        );

        const App = () => {
            const [stats, setStats] = useState({ total: 0, selected: 0, rejected: 0, pending: 0 });
            const [recentRegistrations, setRecentRegistrations] = useState([]);
            const [loading, setLoading] = useState(true);
            const [error, setError] = useState(null);

            useEffect(() => {
                const fetchData = async () => {
                    setLoading(true);
                    setError(null);
                    try {
                        const response = await fetch('api/dashboard.php');
                        const responseBody = await response.text();

                        let data;
                        try {
                            data = JSON.parse(responseBody);
                        } catch (jsonError) {
                            console.error("Erro ao analisar JSON:", jsonError);
                            console.error("Resposta recebida da API:", responseBody);
                            throw new Error("A API retornou uma resposta inválida. Verifique o console do navegador para mais detalhes.");
                        }

                        if (!response.ok) {
                            throw new Error(data.error || `Erro na API: Status ${response.status}`);
                        }
                        
                        setStats({
                            total: data.total,
                            selected: data.selected,
                            rejected: data.rejected,
                            pending: data.pending,
                        });
                        setRecentRegistrations(data.recent);

                    } catch (e) {
                        console.error("Falha ao buscar dados do dashboard:", e);
                        setError(e.message);
                    } finally {
                        setLoading(false);
                        setTimeout(() => {
                            if (typeof tabler !== 'undefined') {
                                tabler.discover();
                            }
                        }, 0);
                    }
                };

                fetchData();
            }, []);

            if (error) {
                return (
                    <div className="flex flex-col min-h-screen">
                        <Navbar />
                        <div className="flex-grow flex items-center justify-center bg-gray-100 p-4">
                            <div className="bg-white p-8 rounded-lg shadow-xl text-center max-w-lg w-full">
                                <i data-tabler-icon="alert-triangle" className="icon w-16 h-16 text-red-500 mx-auto mb-4"></i>
                                <h2 className="text-2xl font-bold text-gray-800 mb-2">Ocorreu um Erro</h2>
                                <p className="text-gray-600 bg-red-50 p-3 rounded-md text-left break-words">{error}</p>
                            </div>
                        </div>
                    </div>
                );
            }
            
            return (
                <div className="min-h-screen">
                    <Navbar />
                    <main className="container mx-auto p-4 md:p-8">
                        <h1 className="text-3xl font-bold text-gray-800 mb-6">Visão Geral da Inscrição</h1>
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                            <DashboardCard title="Total de Inscrições" value={stats.total} icon={<i data-tabler-icon="users" className="icon w-8 h-8"></i>} description="Número total de candidatos inscritos." color="text-senai-blue" loading={loading} />
                            <DashboardCard title="Candidatos Selecionados" value={stats.selected} icon={<i data-tabler-icon="user-check" className="icon w-8 h-8"></i>} description="Aprovados para a próxima etapa." color="text-green-600" loading={loading} />
                            <DashboardCard title="Inscrições Pendentes" value={stats.pending} icon={<i data-tabler-icon="clock" className="icon w-8 h-8"></i>} description="Aguardando avaliação." color="text-yellow-600" loading={loading} />
                            <DashboardCard title="Inscrições Rejeitadas" value={stats.rejected} icon={<i data-tabler-icon="user-x" className="icon w-8 h-8"></i>} description="Candidatos não selecionados." color="text-flapa-red" loading={loading} />
                        </div>

                        <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <div className="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
                                <h3 className="text-xl font-bold text-gray-800 mb-4">Inscrições ao Longo do Tempo</h3>
                                <div className="h-64 bg-gray-200 rounded-lg flex items-center justify-center text-gray-500">
                                    Espaço reservado para o gráfico
                                </div>
                            </div>
                            <RecentRegistrations registrations={recentRegistrations} loading={loading} />
                        </div>
                    </main>
                </div>
            );
        };

        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(<App />);

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof tabler !== 'undefined') {
                tabler.discover();
            }
        });
    </script>
</body>
</html>
