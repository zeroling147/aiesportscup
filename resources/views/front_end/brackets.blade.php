<!DOCTYPE html>
<html lang="en" data-theme="{{ $theme ?? 'light' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($tournament) ? $tournament->name : 'Tournament' }} Brackets</title>
    <link rel="stylesheet" href="{{ asset('assets/css/jquery.bracket.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Define theme variables */
        :root {
            /* Light theme (default) */
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --secondary: #64748b;
            --accent: #f59e0b;
            --success: #10b981;
            --background: #f8fafc;
            --surface: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border: #e2e8f0;
            --bracket-bg: #ffffff;
            --bracket-border: #e2e8f0;
            --bracket-text: #1e293b;
            --bracket-match-bg: #f1f5f9;
            --bracket-match-hover: #e2e8f0;
            --bracket-team-hover: #dbeafe;
            --bracket-connector: #cbd5e1;
            --bracket-header: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            --bracket-header-text: #ffffff;
            --bracket-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            --control-bg: #ffffff;
            --control-border: #e2e8f0;
            --control-hover: #f1f5f9;
            --match-info-bg: #ffffff;
            --match-info-border: #e2e8f0;
            --match-info-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            --match-info-title: #1e293b;
            --match-info-text: #64748b;
            
            /* Transition for smooth theme switching */
            --transition-speed: 0.3s;
        }

        /* Dark theme */
        html[data-theme="dark"] {
            --primary: #7b5cdb; /* Gaming primary color */
            --primary-dark: #6a4bc4;
            --secondary: #8594ac;
            --accent: #ff9f1c;
            --success: #10b981;
            --background: #0a0e1a; /* Deep blue-black for gaming feel */
            --surface: #1a1f2e; /* Slightly lighter than background */
            --text-primary: #e2e8f0;
            --text-secondary: #94a3b8;
            --border: #3d4458;
            --bracket-bg: #1a1f2e;
            --bracket-border: #3d4458;
            --bracket-text: #e2e8f0;
            --bracket-match-bg: #252b3d;
            --bracket-match-hover: #2d3548;
            --bracket-team-hover: #364062;
            --bracket-connector: #3d4458;
            --bracket-header: linear-gradient(135deg, #7b5cdb 0%, #6a4bc4 100%);
            --bracket-header-text: #ffffff;
            --bracket-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            --control-bg: #252b3d;
            --control-border: #3d4458;
            --control-hover: #2d3548;
            --match-info-bg: #252b3d;
            --match-info-border: #3d4458;
            --match-info-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            --match-info-title: #e2e8f0;
            --match-info-text: #94a3b8;
        }

        div.jQBracket .bracket{
            background: var(--background);   
        }
        div.jQBracket .round{
            background: var(--background);  
        }
        div.jQBracket .match{
            background: var(--background);  
        }
        div.jQBracket .team{
            background: var(--background);  
        }
        div.jQBracket .team.win{
            background: var(--background);  
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--background);
            color: var(--text-primary);
            margin: 0;
            padding: 2rem;
            transition: background var(--transition-speed), color var(--transition-speed);
        }

        .tournament-header {
            text-align: center;
            margin-bottom: 3rem;
            padding: 2rem;
            background: var(--bracket-header);
            color: var(--bracket-header-text);
            border-radius: 1rem;
            box-shadow: var(--bracket-shadow);
            transition: background var(--transition-speed), box-shadow var(--transition-speed);
            position: relative;
            overflow: hidden;
        }

        .tournament-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 30% 20%, rgba(123, 92, 219, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 70% 80%, rgba(0, 212, 255, 0.1) 0%, transparent 50%);
            opacity: 0.7;
            z-index: 0;
        }

        .tournament-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, 
                transparent 0%, 
                var(--accent) 20%, 
                var(--primary) 50%, 
                var(--accent) 80%, 
                transparent 100%);
            opacity: 0.7;
        }

        .tournament-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }

        .tournament-header p {
            font-size: 1.125rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .bracket-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            background: var(--bracket-bg);
            border-radius: 0.5rem;
            box-shadow: var(--bracket-shadow);
            transition: background var(--transition-speed), box-shadow var(--transition-speed);
        }

        .bracket-controls {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .bracket-controls button {
            padding: 0.5rem 1rem;
            border: 1px solid var(--control-border);
            border-radius: 0.375rem;
            background: var(--control-bg);
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .bracket-controls button::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 100%;
            background: rgba(123, 92, 219, 0.1);
            transition: width 0.3s ease;
            z-index: -1;
        }

        .bracket-controls button:hover {
            background: var(--control-hover);
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .bracket-controls button:hover::before {
            width: 100%;
        }

        .theme-toggle {
            position: fixed;
            top: 1rem;
            right: 1rem;
            background: var(--control-bg);
            color: var(--text-primary);
            border: 1px solid var(--control-border);
            border-radius: 0.375rem;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s ease;
            z-index: 100;
        }

        .theme-toggle:hover {
            background: var(--control-hover);
            transform: translateY(-2px);
        }

        #tournamentBracket {
            overflow-x: auto;
            padding: 1rem;
            background: var(--bracket-bg);
            transition: background var(--transition-speed);
        }

        /* Custom bracket styling */
        .jQBracket {
            font-family: 'Inter', sans-serif;
            background-color: transparent !important;
        }

        .jQBracket .tools {
            background-color: transparent !important;
        }

        .jQBracket .round {
            transition: background-color var(--transition-speed);
        }

        .jQBracket .team {
            background-color: var(--bracket-match-bg) !important;
            color: var(--bracket-text) !important;
            border-radius: 4px;
            transition: background-color var(--transition-speed), color var(--transition-speed);
            overflow: hidden;
            position: relative;
            z-index: 1;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--bracket-border);
        }

        .jQBracket .team:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary), var(--primary-dark));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .jQBracket .team:hover {
            background-color: var(--bracket-team-hover) !important;
            transform: translateX(3px);
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);
        }

        .jQBracket .team:hover:before {
            opacity: 1;
        }

        .jQBracket .team .label {
            padding: 6px 10px !important;
            font-weight: 500;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .jQBracket .team:hover .label {
            font-weight: 600;
            color: var(--primary) !important;
        }

        .jQBracket .team.win {
            background-color: rgba(16, 185, 129, 0.2) !important;
            border-color: var(--success);
        }

        .jQBracket .team.win:before {
            background: linear-gradient(to bottom, var(--success), var(--success));
            opacity: 1;
        }

        .jQBracket .team.win .label {
            color: var(--success) !important;
            font-weight: 600;
        }

        .jQBracket .team.lose {
            background-color: rgba(239, 68, 68, 0.1) !important;
            border-color: var(--gaming-danger);
        }

        .jQBracket .team.lose:before {
            background: linear-gradient(to bottom, var(--gaming-danger), var(--gaming-danger));
            opacity: 0.5;
        }

        .jQBracket .score {
            background-color: rgba(0, 0, 0, 0.05) !important;
            color: var(--text-primary) !important;
            font-weight: 600;
            border-radius: 0 4px 4px 0;
            padding: 6px 10px !important;
            min-width: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .jQBracket .team:hover .score {
            background-color: rgba(123, 92, 219, 0.15) !important;
            color: var(--primary) !important;
        }

        .jQBracket .team.win .score {
            background-color: rgba(16, 185, 129, 0.3) !important;
            color: var(--success) !important;
        }

        .jQBracket .team.lose .score {
            background-color: rgba(239, 68, 68, 0.2) !important;
            color: var(--gaming-danger) !important;
        }

        .jQBracket .connector,
        .jQBracket .line {
            border-color: var(--bracket-connector) !important;
            transition: border-color var(--transition-speed);
        }

        .jQBracket .label {
            color: var(--text-secondary) !important;
            transition: color var(--transition-speed);
            font-size: 12px;
            font-weight: 500;
        }

        .match-info {
            position: fixed;
            bottom: 1rem;
            right: 1rem;
            background: var(--match-info-bg);
            padding: 1rem;
            border-radius: 0.375rem;
            box-shadow: var(--match-info-shadow);
            max-width: 300px;
            display: none;
            z-index: 1000;
            border: 1px solid var(--match-info-border);
            transition: background var(--transition-speed), box-shadow var(--transition-speed);
        }

        .match-info.active {
            display: block;
            animation: fadeIn 0.3s ease-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .match-info h3 {
            margin: 0 0 0.5rem 0;
            color: var(--match-info-title);
            font-size: 1rem;
            font-weight: 600;
            transition: color var(--transition-speed);
        }

        .match-info p {
            margin: 0.25rem 0;
            color: var(--match-info-text);
            font-size: 0.875rem;
            transition: color var(--transition-speed);
        }

        .match-info strong {
            color: var(--match-info-title);
            transition: color var(--transition-speed);
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .tournament-header {
                padding: 1rem;
                margin-bottom: 2rem;
            }

            .tournament-header h1 {
                font-size: 2rem;
            }

            .bracket-container {
                padding: 1rem;
            }

            .bracket-controls {
                flex-direction: column;
            }

            .match-info {
                position: static;
                margin-top: 1rem;
                max-width: 100%;
            }
        }
    </style>
</head>

<body>
    <button class="theme-toggle" id="themeToggle">
        {{ $theme === 'dark' ? 'Switch to Light' : 'Switch to Dark' }}
    </button>
   
    <div class="tournament-header">
        <h1>{{ isset($tournament) ? $tournament->name : 'Tournament Brackets' }}</h1>
        <p>View the tournament progression and match results</p>
    </div>

    <div class="bracket-container">
        <div class="bracket-controls">
            <button id="zoomIn">Zoom In</button>
            <button id="zoomOut">Zoom Out</button>
            <button id="resetZoom">Reset Zoom</button>
        </div>

        <div id="tournamentBracket" class="demo"></div>

        <div class="match-info" id="matchInfo">
            <h3>Match Details</h3>
            <div id="matchDetails">
                <p>Click on a match to view its details.</p>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.bracket.min.js') }}"></script>

    <script>
        var tournamentData = @json($tournamentData);
        var currentZoom = 1;
        var currentTheme = "{{ $theme ?? 'light' }}";

        function onclick(data) {
            $('#matchCallback').text("onclick(data: '" + data + "')");
            console.log(data);

            try {
                Print.postMessage(data);
            } catch (error) {
                var url = "{{ route('dashboard.matchDetails', ':data') }}";
                url = url.replace(':data', data);
                window.location.href = url;
            }
        }

        function onhover(data, hover) {
            if (hover) {
                $('#matchInfo').addClass('active');
                $('#matchDetails').html('<p><strong>Match ID:</strong> ' + data + '</p>' +
                    '<p><strong>Status:</strong> Ongoing</p>' +
                    '<p>Click to view full details</p>');
            } else {
                $('#matchInfo').removeClass('active');
            }
        }

        function updateZoom() {
            $('#tournamentBracket').css('transform', `scale(${currentZoom})`);
            $('#tournamentBracket').css('transform-origin', 'center top');
        }

        // Toggle theme function
        function toggleTheme() {
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', newTheme);
            
            // Update button text
            $('#themeToggle').text(newTheme === 'dark' ? 'Switch to Light' : 'Switch to Dark');
            
            // Update URL without page refresh
            const url = new URL(window.location);
            url.searchParams.set('theme', newTheme);
            window.history.pushState({}, '', url);
            
            currentTheme = newTheme;
        }

        $(function() {
            $('#tournamentBracket').bracket({
                init: tournamentData,
                teamWidth: 150,  // Increased team width for better readability
                scoreWidth: 30,
                matchMargin: 25,
                roundMargin: 50,
                onMatchClick: onclick,
                onMatchHover: onhover,
                skipConsolationRound: false,
                skipSecondaryFinal: false
            });

            $('#zoomIn').click(function() {
                if (currentZoom < 2) {
                    currentZoom += 0.1;
                    updateZoom();
                }
            });

            $('#zoomOut').click(function() {
                if (currentZoom > 0.5) {
                    currentZoom -= 0.1;
                    updateZoom();
                }
            });

            $('#resetZoom').click(function() {
                currentZoom = 1;
                updateZoom();
            });
            
            $('#themeToggle').click(function() {
                toggleTheme();
            });

            $(document).click(function(e) {
                if (!$(e.target).closest('#tournamentBracket, #matchInfo').length) {
                    $('#matchInfo').removeClass('active');
                }
            });
        });
    </script>
</body>

</html>
