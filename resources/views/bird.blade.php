    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sky Runner - Enhanced Bird Adventure</title>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Fredoka+One:wght@400&family=Nunito:wght@400;600;700;800&display=swap');

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                background: linear-gradient(135deg, #87CEEB 0%, #98D8E8 50%, #B0E0E6 100%);
                font-family: 'Nunito', sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                overflow: hidden;
                position: relative;
            }

            .clouds {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                pointer-events: none;
                z-index: 1;
            }

            .cloud {
                position: absolute;
                background: rgba(255, 255, 255, 0.8);
                border-radius: 50px;
                opacity: 0.6;
                animation: float 20s infinite linear;
            }

            @keyframes float {
                from { transform: translateX(-100px); }
                to { transform: translateX(calc(100vw + 100px)); }
            }

            .game-container {
                position: relative;
                z-index: 10;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }

            .game-header {
                text-align: center;
                margin-bottom: 15px;
            }

            .game-title {
                font-family: 'Fredoka One', cursive;
                color: #2E8B57;
                font-size: 2.8rem;
                text-shadow: 3px 3px 0px #FFD700, -1px -1px 0px #228B22;
                margin-bottom: 10px;
                animation: bounce 2s ease-in-out infinite;
            }

            @keyframes bounce {
                0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
                40% { transform: translateY(-10px); }
                60% { transform: translateY(-5px); }
            }

            .game-stats {
                display: flex;
                gap: 20px;
                margin-bottom: 10px;
            }

            .stat-item {
                background: rgba(255, 255, 255, 0.9);
                border: 3px solid #32CD32;
                border-radius: 15px;
                padding: 8px 15px;
                font-weight: 800;
                color: #2E8B57;
                font-size: 1.1rem;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            }

            .game-canvas {
                border: 4px solid #228B22;
                border-radius: 20px;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
                background: linear-gradient(180deg, #87CEEB 0%, #98FB98 100%);
            }

            .controls-panel {
                display: flex;
                gap: 15px;
                margin-top: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .control-btn {
                background: linear-gradient(45deg, #32CD32, #228B22);
                border: none;
                color: white;
                padding: 12px 20px;
                border-radius: 25px;
                cursor: pointer;
                font-family: 'Nunito', sans-serif;
                font-weight: 700;
                font-size: 1rem;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(50, 205, 50, 0.4);
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .control-btn:hover {
                transform: translateY(-2px) scale(1.05);
                box-shadow: 0 6px 20px rgba(50, 205, 50, 0.6);
            }

            .control-btn:active {
                transform: translateY(0) scale(0.98);
            }

            .control-btn.danger {
                background: linear-gradient(45deg, #FF6347, #FF4500);
                box-shadow: 0 4px 15px rgba(255, 99, 71, 0.4);
            }

            .control-btn.danger:hover {
                box-shadow: 0 6px 20px rgba(255, 99, 71, 0.6);
            }

            .game-info {
                background: rgba(255, 255, 255, 0.9);
                border: 2px solid #32CD32;
                border-radius: 15px;
                padding: 15px;
                margin-top: 15px;
                text-align: center;
                color: #2E8B57;
                font-weight: 600;
                max-width: 600px;
            }

            .powerup-indicator {
                position: absolute;
                top: 10px;
                left: 10px;
                background: rgba(255, 215, 0, 0.9);
                border: 2px solid #FFD700;
                border-radius: 10px;
                padding: 8px 12px;
                font-weight: 700;
                color: #B8860B;
                display: none;
            }

            .modal {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.8);
                display: none;
                justify-content: center;
                align-items: center;
                z-index: 1000;
            }

            .modal-content {
                background: linear-gradient(145deg, #ffffff, #f0f0f0);
                border: 4px solid #32CD32;
                border-radius: 20px;
                padding: 30px;
                text-align: center;
                color: #2E8B57;
                max-width: 400px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            }

            .modal-title {
                font-family: 'Fredoka One', cursive;
                font-size: 2.5rem;
                margin-bottom: 20px;
                color: #FF6347;
                text-shadow: 2px 2px 0px #FFD700;
            }

            .modal-stats {
                margin: 20px 0;
                font-size: 1.3rem;
                font-weight: 700;
            }

            .modal-btn {
                background: linear-gradient(45deg, #32CD32, #228B22);
                border: none;
                color: white;
                padding: 15px 30px;
                border-radius: 25px;
                cursor: pointer;
                font-family: 'Nunito', sans-serif;
                font-weight: 700;
                font-size: 1.2rem;
                margin: 10px;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(50, 205, 50, 0.4);
            }

            .modal-btn:hover {
                transform: scale(1.05);
                box-shadow: 0 6px 20px rgba(50, 205, 50, 0.6);
            }

            .difficulty-selector {
                display: flex;
                gap: 10px;
                justify-content: center;
                margin: 15px 0;
            }

            .difficulty-btn {
                padding: 8px 15px;
                border: 2px solid #32CD32;
                background: white;
                border-radius: 15px;
                cursor: pointer;
                font-weight: 600;
                transition: all 0.3s ease;
            }

            .difficulty-btn.active {
                background: #32CD32;
                color: white;
            }

            @media (max-width: 768px) {
                .game-title {
                    font-size: 2rem;
                }
                .game-stats {
                    flex-direction: column;
                    gap: 10px;
                }
                .controls-panel {
                    flex-direction: column;
                    align-items: center;
                }
            }
        </style>
    </head>
    <body>
        <div class="clouds"></div>
        
        <div class="game-container">
            <div class="game-header">
                <h1 class="game-title">
                    <i class="fas fa-dove"></i> SKY RUNNER <i class="fas fa-feather-alt"></i>
                </h1>
                
                <div class="game-stats">
                   
                    <div class="stat-item">
                         <input type="text" id="playerName" placeholder="Enter your name">
                    <button onclick="startGame()">Start Game</button>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-trophy"></i> Score: <span id="currentScore">0</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-crown"></i> Best: <span id="bestScore">0</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-heart"></i> Lives: <span id="livesCount">3</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-tachometer-alt"></i> Level: <span id="currentLevel">1</span>
                    </div>
                </div>

                <div class="difficulty-selector">
                    <button class="difficulty-btn active" onclick="setDifficulty('easy')">Easy</button>
                    <button class="difficulty-btn" onclick="setDifficulty('normal')">Normal</button>
                    <button class="difficulty-btn" onclick="setDifficulty('hard')">Hard</button>
                </div>
            </div>
            
            <div style="position: relative;">
                <canvas id="gameCanvas" class="game-canvas" width="600" height="700"></canvas>
                <div class="powerup-indicator" id="powerupIndicator">
                    <i class="fas fa-star"></i> <span id="powerupText">Shield Active!</span>
                </div>
            </div>
            
            <div class="controls-panel">
                <button class="control-btn" onclick="startGame()">
                    <i class="fas fa-play"></i> Start Game
                </button>
                <button class="control-btn" onclick="pauseGame()">
                    <i class="fas fa-pause"></i> Pause
                </button>
                <button class="control-btn danger" onclick="resetGame()">
                    <i class="fas fa-redo"></i> Reset
                </button>
            </div>
            
            <div class="game-info">
                <p><i class="fas fa-mouse-pointer"></i> <strong>Click</strong> or press <strong>SPACEBAR</strong> to flap</p>
                <p><i class="fas fa-gem"></i> Collect power-ups for special abilities!</p>
                <p><i class="fas fa-shield-alt"></i> Shield protects you • <i class="fas fa-clock"></i> Slow-Mo gives you time • <i class="fas fa-star"></i> Score Boost doubles points</p>
            </div>
        </div>

        <!-- Game Over Modal -->
        <div class="modal" id="gameOverModal">
            <div class="modal-content">
                <div class="modal-title">
                    <i class="fas fa-skull-crossbones"></i> Game Over!
                </div>
                <div class="modal-stats">
                    <div>Final Score: <span id="finalScore">0</span></div>
                    <div>Best Score: <span id="modalBestScore">0</span></div>
                    <div>Level Reached: <span id="finalLevel">1</span></div>
                </div>
                <button class="modal-btn" onclick="resetGame()">
                    <i class="fas fa-play"></i> Play Again
                </button>
            </div>
        </div>

        <!-- Level Up Modal -->
        <div class="modal" id="levelUpModal">
            <div class="modal-content">
                <div class="modal-title" style="color: #32CD32;">
                    <i class="fas fa-level-up-alt"></i> Level Up!
                </div>
                <div class="modal-stats">
                    <div>Level <span id="newLevel">2</span> Reached!</div>
                    <div>Game Speed Increased</div>
                </div>
                <button class="modal-btn" onclick="closeLevelUpModal()">
                    <i class="fas fa-arrow-right"></i> Continue
                </button>
            </div>
        </div>

        <script>

            let playerName = "Guest";

            // Game Configuration
            const CONFIG = {
                easy: { gravity: 0.2, pipeSpeed: 2, pipeGap: 160, pipeFreq: 130 },
                normal: { gravity: 0.25, pipeSpeed: 3, pipeGap: 140, pipeFreq: 110 },
                hard: { gravity: 0.35, pipeSpeed: 4, pipeGap: 120, pipeFreq: 90 }
            };

            // Game Canvas Setup
            const canvas = document.getElementById("gameCanvas");
            const ctx = canvas.getContext("2d");

            // Game State
            let gameState = {
                current: 'ready', // ready, playing, paused, gameOver
                frames: 0,
                score: 0,
                bestScore: parseInt(localStorage.getItem("skyRunnerBest")) || 0,
                lives: 3,
                level: 1,
                difficulty: 'normal',
                isPaused: false,
                config: CONFIG.normal
            };

            // Power-ups
            const powerUps = {
                list: [],
                types: {
                    shield: { color: '#00CED1', icon: '🛡️', duration: 300 },
                    slowmo: { color: '#FF69B4', icon: '⏰', duration: 200 },
                    scoreBoost: { color: '#FFD700', icon: '⭐', duration: 250 }
                },
                active: null,
                activeTime: 0
            };

            // Player (Bird)
            const player = {
                x: 100,
                y: canvas.height / 2,
                width: 35,
                height: 25,
                velocity: 0,
                maxVelocity: 12,
                flapPower: -5,
                rotation: 0,
                color: '#FF6347',
                trail: [],
                
                update() {
                    if (gameState.current !== 'playing') return;
                    
                    // Apply gravity
                    this.velocity += gameState.config.gravity;
                    this.velocity = Math.min(this.velocity, this.maxVelocity);
                    this.y += this.velocity;
                    
                    // Rotation based on velocity
                    this.rotation = Math.max(-30, Math.min(30, this.velocity * 3));
                    
                    // Boundary collision
                    if (this.y <= 0) {
                        this.y = 0;
                        this.velocity = 0;
                    }
                    if (this.y >= canvas.height - 100 - this.height) {
                        if (!powerUps.active || powerUps.active !== 'shield') {
                            this.takeDamage();
                        }
                    }
                    
                    // Update trail
                    this.trail.push({x: this.x + this.width/2, y: this.y + this.height/2, alpha: 1});
                    if (this.trail.length > 8) this.trail.shift();
                    
                    for (let i = 0; i < this.trail.length; i++) {
                        this.trail[i].alpha -= 0.15;
                    }
                },
                
                draw() {
                    // Draw trail
                    this.trail.forEach((point, index) => {
                        if (point.alpha > 0) {
                            ctx.globalAlpha = point.alpha * 0.5;
                            ctx.fillStyle = this.color;
                            ctx.beginPath();
                            ctx.arc(point.x, point.y, 8 - index, 0, Math.PI * 2);
                            ctx.fill();
                        }
                    });
                    ctx.globalAlpha = 1;
                    
                    // Draw bird
                    ctx.save();
                    ctx.translate(this.x + this.width/2, this.y + this.height/2);
                    ctx.rotate(this.rotation * Math.PI / 180);
                    
                    // Bird body gradient
                    const gradient = ctx.createRadialGradient(0, 0, 0, 0, 0, this.width/2);
                    gradient.addColorStop(0, this.color);
                    gradient.addColorStop(1, '#FF4500');
                    
                    ctx.fillStyle = gradient;
                    ctx.fillRect(-this.width/2, -this.height/2, this.width, this.height);
                    
                    // Bird eye
                    ctx.fillStyle = 'white';
                    ctx.beginPath();
                    ctx.arc(this.width/4, -this.height/4, 6, 0, Math.PI * 2);
                    ctx.fill();
                    
                    ctx.fillStyle = 'black';
                    ctx.beginPath();
                    ctx.arc(this.width/4 + 2, -this.height/4, 3, 0, Math.PI * 2);
                    ctx.fill();
                    
                    // Wing animation
                    const wingOffset = Math.sin(gameState.frames * 0.3) * 5;
                    ctx.fillStyle = '#FF8C00';
                    ctx.fillRect(-this.width/3, wingOffset - 3, this.width/2, 6);
                    
                    // Shield effect
                    if (powerUps.active === 'shield') {
                        ctx.strokeStyle = '#00CED1';
                        ctx.lineWidth = 3;
                        ctx.beginPath();
                        ctx.arc(0, 0, this.width + 10, 0, Math.PI * 2);
                        ctx.stroke();
                    }
                    
                    ctx.restore();
                },
                
                flap() {
                    if (gameState.current === 'playing') {
                        this.velocity = this.flapPower;
                        createParticles(this.x, this.y + this.height/2, '#87CEEB', 5);
                    }
                },
                
                takeDamage() {
                    gameState.lives--;
                    updateUI();
                    
                    if (gameState.lives <= 0) {
                        endGame();
                    } else {
                        this.y = canvas.height / 2;
                        this.velocity = 0;
                        createParticles(this.x, this.y, '#FF0000', 10);
                    }
                },
                
                reset() {
                    this.y = canvas.height / 2;
                    this.velocity = 0;
                    this.rotation = 0;
                    this.trail = [];
                }
            };

            // Obstacles (Pipes)
            const obstacles = {
                list: [],
                width: 60,
                
                create() {
                    const minHeight = 80;
                    const maxHeight = canvas.height - gameState.config.pipeGap - minHeight - 100;
                    const height = Math.random() * (maxHeight - minHeight) + minHeight;
                    
                    this.list.push({
                        x: canvas.width,
                        topHeight: height,
                        bottomY: height + gameState.config.pipeGap,
                        bottomHeight: canvas.height - 100 - (height + gameState.config.pipeGap),
                        passed: false,
                        scored: false
                    });
                },
                
                update() {
                    if (gameState.current !== 'playing') return;
                    
                    const speed = powerUps.active === 'slowmo' ? gameState.config.pipeSpeed * 0.5 : gameState.config.pipeSpeed;
                    
                    // Spawn new obstacles
                    if (gameState.frames % gameState.config.pipeFreq === 0) {
                        this.create();
                    }
                    
                    // Update existing obstacles
                    for (let i = this.list.length - 1; i >= 0; i--) {
                        const obstacle = this.list[i];
                        obstacle.x -= speed;
                        
                        // Check collision
                        if (this.checkCollision(obstacle)) {
                            if (powerUps.active === 'shield') {
                                // Shield protects from collision
                                powerUps.active = null;
                                powerUps.activeTime = 0;
                                updatePowerUpIndicator();
                            } else {
                                player.takeDamage();
                            }
                        }
                        
                        // Score when passed
                        if (!obstacle.scored && obstacle.x + this.width < player.x) {
                            obstacle.scored = true;
                            const scoreMultiplier = powerUps.active === 'scoreBoost' ? 2 : 1;
                            gameState.score += scoreMultiplier;
                            
                            // Level up every 10 points
                            if (gameState.score % 10 === 0 && gameState.score > 0) {
                                levelUp();
                            }
                            
                            updateUI();
                            createParticles(obstacle.x + this.width/2, obstacle.bottomY - 20, '#32CD32', 3);
                        }
                        
                        // Remove off-screen obstacles
                        if (obstacle.x + this.width < 0) {
                            this.list.splice(i, 1);
                        }
                    }
                },
                
                draw() {
                    this.list.forEach(obstacle => {
                        // Pipe gradient
                        const gradient = ctx.createLinearGradient(obstacle.x, 0, obstacle.x + this.width, 0);
                        gradient.addColorStop(0, '#228B22');
                        gradient.addColorStop(0.5, '#32CD32');
                        gradient.addColorStop(1, '#228B22');
                        
                        ctx.fillStyle = gradient;
                        
                        // Top pipe
                        ctx.fillRect(obstacle.x, 0, this.width, obstacle.topHeight);
                        
                        // Bottom pipe
                        ctx.fillRect(obstacle.x, obstacle.bottomY, this.width, obstacle.bottomHeight);
                        
                        // Pipe caps
                        ctx.fillStyle = '#006400';
                        ctx.fillRect(obstacle.x - 5, obstacle.topHeight - 20, this.width + 10, 20);
                        ctx.fillRect(obstacle.x - 5, obstacle.bottomY, this.width + 10, 20);
                    });
                },
                
                checkCollision(obstacle) {
                    return player.x < obstacle.x + this.width &&
                        player.x + player.width > obstacle.x &&
                        (player.y < obstacle.topHeight || 
                            player.y + player.height > obstacle.bottomY);
                },
                
                reset() {
                    this.list = [];
                }
            };

            // Power-up System
            powerUps.create = function() {
                if (Math.random() < 0.15) { // 15% chance
                    const types = Object.keys(this.types);
                    const type = types[Math.floor(Math.random() * types.length)];
                    
                    this.list.push({
                        x: canvas.width,
                        y: Math.random() * (canvas.height - 200) + 100,
                        width: 30,
                        height: 30,
                        type: type,
                        collected: false,
                        pulse: 0
                    });
                }
            };

            powerUps.update = function() {
                if (gameState.current !== 'playing') return;
                
                // Update active power-up
                if (this.active) {
                    this.activeTime--;
                    if (this.activeTime <= 0) {
                        this.active = null;
                        updatePowerUpIndicator();
                    }
                }
                
                // Spawn power-ups
                if (gameState.frames % 200 === 0) {
                    this.create();
                }
                
                // Update existing power-ups
                for (let i = this.list.length - 1; i >= 0; i--) {
                    const powerup = this.list[i];
                    powerup.x -= gameState.config.pipeSpeed;
                    powerup.pulse += 0.2;
                    
                    // Check collection
                    if (this.checkCollection(powerup)) {
                        this.activate(powerup.type);
                        this.list.splice(i, 1);
                        createParticles(powerup.x, powerup.y, this.types[powerup.type].color, 8);
                        continue;
                    }
                    
                    // Remove off-screen power-ups
                    if (powerup.x + powerup.width < 0) {
                        this.list.splice(i, 1);
                    }
                }
            };

            powerUps.draw = function() {
                this.list.forEach(powerup => {
                    const scale = 1 + Math.sin(powerup.pulse) * 0.2;
                    const size = powerup.width * scale;
                    
                    ctx.save();
                    ctx.translate(powerup.x + powerup.width/2, powerup.y + powerup.height/2);
                    ctx.scale(scale, scale);
                    
                    // Glow effect
                    ctx.shadowColor = this.types[powerup.type].color;
                    ctx.shadowBlur = 20;
                    
                    ctx.fillStyle = this.types[powerup.type].color;
                    ctx.beginPath();
                    ctx.arc(0, 0, powerup.width/2, 0, Math.PI * 2);
                    ctx.fill();
                    
                    // Icon
                    ctx.shadowBlur = 0;
                    ctx.fillStyle = 'white';
                    ctx.font = 'bold 16px Arial';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(this.types[powerup.type].icon, 0, 0);
                    
                    ctx.restore();
                });
            };

            powerUps.checkCollection = function(powerup) {
                return player.x < powerup.x + powerup.width &&
                    player.x + player.width > powerup.x &&
                    player.y < powerup.y + powerup.height &&
                    player.y + player.height > powerup.y;
            };

            powerUps.activate = function(type) {
                this.active = type;
                this.activeTime = this.types[type].duration;
                updatePowerUpIndicator();
            };

            // Particle System
            const particles = [];

            function createParticles(x, y, color, count) {
                for (let i = 0; i < count; i++) {
                    particles.push({
                        x: x,
                        y: y,
                        vx: (Math.random() - 0.5) * 8,
                        vy: (Math.random() - 0.5) * 8,
                        color: color,
                        life: 30,
                        maxLife: 30,
                        size: Math.random() * 4 + 2
                    });
                }
            }

            function updateParticles() {
                for (let i = particles.length - 1; i >= 0; i--) {
                    const p = particles[i];
                    p.x += p.vx;
                    p.y += p.vy;
                    p.vy += 0.1; // gravity
                    p.life--;
                    
                    if (p.life <= 0) {
                        particles.splice(i, 1);
                    }
                }
            }

            function drawParticles() {
                particles.forEach(p => {
                    const alpha = p.life / p.maxLife;
                    ctx.globalAlpha = alpha;
                    ctx.fillStyle = p.color;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.size * alpha, 0, Math.PI * 2);
                    ctx.fill();
                });
                ctx.globalAlpha = 1;
            }

            // Background
            function drawBackground() {
                // Sky gradient
                const gradient = ctx.createLinearGradient(0, 0, 0, canvas.height);
                gradient.addColorStop(0, '#87CEEB');
                gradient.addColorStop(0.7, '#98FB98');
                gradient.addColorStop(1, '#90EE90');
                
                ctx.fillStyle = gradient;
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                
                // Moving clouds
                const cloudOffset = (gameState.frames * 0.5) % 200;
                ctx.fillStyle = 'rgba(255, 255, 255, 0.8)';
                
                for (let i = 0; i < 4; i++) {
                    const x = i * 200 - cloudOffset;
                    const y = 50 + i * 30;
                    drawCloud(x, y, 40 + i * 10);
                }
                
                // Ground
                ctx.fillStyle = '#8B4513';
                ctx.fillRect(0, canvas.height - 100, canvas.width, 100);
                
                // Grass
                ctx.fillStyle = '#228B22';
                ctx.fillRect(0, canvas.height - 100, canvas.width, 20);
            }

            function drawCloud(x, y, size) {
                ctx.beginPath();
                ctx.arc(x, y, size, 0, Math.PI * 2);
                ctx.arc(x + size * 0.8, y, size * 0.8, 0, Math.PI * 2);
                ctx.arc(x + size * 0.4, y - size * 0.5, size * 0.6, 0, Math.PI * 2);
                ctx.fill();
            }

            // UI Functions
            function updateUI() {
                document.getElementById('currentScore').textContent = gameState.score;
                document.getElementById('bestScore').textContent = gameState.bestScore;
                document.getElementById('livesCount').textContent = gameState.lives;
                document.getElementById('currentLevel').textContent = gameState.level;
            }

            function updatePowerUpIndicator() {
                const indicator = document.getElementById('powerupIndicator');
                const text = document.getElementById('powerupText');
                
                if (powerUps.active) {
                    const powerup = powerUps.types[powerUps.active];
                    indicator.style.display = 'block';
                    indicator.style.background = `rgba(${powerup.color.slice(1).match(/.{2}/g).map(x => parseInt(x, 16)).join(', ')}, 0.9)`;
                    
                    let powerupName = '';
                    switch(powerUps.active) {
                        case 'shield': powerupName = 'Shield Active!'; break;
                        case 'slowmo': powerupName = 'Slow Motion!'; break;
                        case 'scoreBoost': powerupName = 'Score Boost!'; break;
                    }
                    text.textContent = `${powerupName} (${Math.ceil(powerUps.activeTime / 60)}s)`;
                } else {
                    indicator.style.display = 'none';
                }
            }

            function setDifficulty(difficulty) {
                gameState.difficulty = difficulty;
                gameState.config = CONFIG[difficulty];
                
                // Update UI
                document.querySelectorAll('.difficulty-btn').forEach(btn => btn.classList.remove('active'));
                event.target.classList.add('active');
            }

                function startGame() {

                      const inputName = document.getElementById("playerName")?.value;
                        if (inputName) playerName = inputName;

                    if (gameState.current === 'ready' || gameState.current === 'paused') {
                        gameState.current = 'playing';
                        gameState.isPaused = false;
                    }
                }

            function pauseGame() {
                if (gameState.current === 'playing') {
                    gameState.current = 'paused';
                    gameState.isPaused = true;
                } else if (gameState.current === 'paused') {
                    gameState.current = 'playing';
                    gameState.isPaused = false;
                }
            }

            function levelUp() {
                gameState.level++;
                
                // Increase difficulty slightly
                gameState.config.pipeSpeed += 0.2;
                gameState.config.pipeFreq = Math.max(60, gameState.config.pipeFreq - 5);
                
                // Show level up modal
                document.getElementById('newLevel').textContent = gameState.level;
                document.getElementById('levelUpModal').style.display = 'flex';
                
                // Auto-close after 2 seconds
                setTimeout(() => {
                    closeLevelUpModal();
                }, 200);
                
                updateUI();
            }

            function closeLevelUpModal() {
                document.getElementById('levelUpModal').style.display = 'none';
            }

            function endGame() {
            gameState.current = 'gameOver';
            
            if (gameState.score > gameState.bestScore) {
                gameState.bestScore = gameState.score;
                localStorage.setItem("skyRunnerBest", gameState.bestScore);
            }

            // Save score to Laravel backend
            fetch("{{ url('/save-score') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    player: playerName, // or ask player name before game
                    score: gameState.score,
                    level: gameState.level
                })


            });

    // Update modal
    document.getElementById('finalScore').textContent = gameState.score;
    document.getElementById('modalBestScore').textContent = gameState.bestScore;
    document.getElementById('finalLevel').textContent = gameState.level;
    document.getElementById('gameOverModal').style.display = 'flex';
    
    updateUI();
}


            function resetGame() {
                // Reset game state
                gameState.current = 'ready';
                gameState.score = 0;
                gameState.lives = 3;
                gameState.level = 1;
                gameState.frames = 0;
                gameState.config = CONFIG[gameState.difficulty];
                
                // Reset game objects
                player.reset();
                obstacles.reset();
                powerUps.list = [];
                powerUps.active = null;
                powerUps.activeTime = 0;
                particles.length = 0;
                
                // Hide modals
                document.getElementById('gameOverModal').style.display = 'none';
                document.getElementById('levelUpModal').style.display = 'none';
                
                updateUI();
                updatePowerUpIndicator();
            }

            // Controls
            document.addEventListener('keydown', (e) => {
                if (e.code === 'Space') {
                    e.preventDefault();
                    if (gameState.current === 'ready') {
                        startGame();
                    } else if (gameState.current === 'playing') {
                        player.flap();
                    }
                }
                
                if (e.code === 'KeyP') {
                    pauseGame();
                }
                
                if (e.code === 'KeyR') {
                    resetGame();
                }
            });

            canvas.addEventListener('click', (e) => {
                e.preventDefault();
                if (gameState.current === 'ready') {
                    startGame();
                } else if (gameState.current === 'playing') {
                    player.flap();
                }
            });

            // Touch support for mobile
            canvas.addEventListener('touchstart', (e) => {
                e.preventDefault();
                if (gameState.current === 'ready') {
                    startGame();
                } else if (gameState.current === 'playing') {
                    player.flap();
                }
            });

            // Game Loop
            function gameLoop() {
                // Update
                if (gameState.current === 'playing') {
                    gameState.frames++;
                    player.update();
                    obstacles.update();
                    powerUps.update();
                    updateParticles();
                    updatePowerUpIndicator();
                }
                
                // Draw
                drawBackground();
                obstacles.draw();
                powerUps.draw();
                player.draw();
                drawParticles();
                
                // Draw game state overlays
                if (gameState.current === 'ready') {
                    drawReadyScreen();
                } else if (gameState.current === 'paused') {
                    drawPauseScreen();
                }
                
                requestAnimationFrame(gameLoop);
            }

            function drawReadyScreen() {
                // Semi-transparent overlay
                ctx.fillStyle = 'rgba(0, 0, 0, 0.5)';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                
                // Ready text
                ctx.fillStyle = '#FFD700';
                ctx.font = 'bold 36px Fredoka One';
                ctx.textAlign = 'center';
                ctx.strokeStyle = '#FF6347';
                ctx.lineWidth = 3;
                ctx.strokeText('READY TO FLY?', canvas.width/2, canvas.height/2 - 50);
                ctx.fillText('READY TO FLY?', canvas.width/2, canvas.height/2 - 50);
                
                ctx.font = 'bold 20px Nunito';
                ctx.fillStyle = '#FFFFFF';
                ctx.fillText('Click or Press SPACE to Start', canvas.width/2, canvas.height/2 + 20);
            }

            function drawPauseScreen() {
                // Semi-transparent overlay
                ctx.fillStyle = 'rgba(0, 0, 0, 0.7)';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                
                // Paused text
                ctx.fillStyle = '#FF6347';
                ctx.font = 'bold 48px Fredoka One';
                ctx.textAlign = 'center';
                ctx.strokeStyle = '#FFD700';
                ctx.lineWidth = 4;
                ctx.strokeText('PAUSED', canvas.width/2, canvas.height/2);
                ctx.fillText('PAUSED', canvas.width/2, canvas.height/2);
                
                ctx.font = 'bold 18px Nunito';
                ctx.fillStyle = '#FFFFFF';
                ctx.fillText('Press P to Resume', canvas.width/2, canvas.height/2 + 50);
            }

            // Create animated clouds in background
            function createAnimatedClouds() {
                const cloudsContainer = document.querySelector('.clouds');
                
                function addCloud() {
                    const cloud = document.createElement('div');
                    cloud.className = 'cloud';
                    
                    const size = Math.random() * 60 + 40;
                    cloud.style.width = size + 'px';
                    cloud.style.height = size * 0.6 + 'px';
                    cloud.style.top = Math.random() * 40 + '%';
                    cloud.style.animationDuration = (Math.random() * 10 + 15) + 's';
                    
                    // Add multiple cloud parts for realistic look
                    cloud.innerHTML = `
                        <div style="position: absolute; width: 60%; height: 100%; border-radius: 50px; background: inherit; left: 0;"></div>
                        <div style="position: absolute; width: 80%; height: 80%; border-radius: 50px; background: inherit; right: 0; top: 10%;"></div>
                        <div style="position: absolute; width: 50%; height: 70%; border-radius: 50px; background: inherit; left: 30%; top: -20%;"></div>
                    `;
                    
                    cloudsContainer.appendChild(cloud);
                    
                    // Remove cloud after animation
                    setTimeout(() => {
                        if (cloud.parentNode) {
                            cloud.parentNode.removeChild(cloud);
                        }
                    }, 25000);
                }
                
                // Add initial clouds
                for (let i = 0; i < 3; i++) {
                    setTimeout(addCloud, i * 5000);
                }
                
                // Continue adding clouds
                setInterval(addCloud, 8000);
            }

            // Sound effects (using Web Audio API)
            function createAudioContext() {
                window.audioContext = window.audioContext || new (window.AudioContext || window.webkitAudioContext)();
                return window.audioContext;
            }

            function playSound(frequency, duration, type = 'sine') {
                try {
                    const audioContext = createAudioContext();
                    const oscillator = audioContext.createOscillator();
                    const gainNode = audioContext.createGain();
                    
                    oscillator.connect(gainNode);
                    gainNode.connect(audioContext.destination);
                    
                    oscillator.frequency.value = frequency;
                    oscillator.type = type;
                    
                    gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
                    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + duration);
                    
                    oscillator.start(audioContext.currentTime);
                    oscillator.stop(audioContext.currentTime + duration);
                } catch (e) {
                    // Audio not supported
                }
            }

            // Add sound effects to game events
            const originalFlap = player.flap;
            player.flap = function() {
                originalFlap.call(this);
                playSound(400, 0.1, 'square');
            };

            const originalActivate = powerUps.activate;
            powerUps.activate = function(type) {
                originalActivate.call(this, type);
                playSound(600, 0.3, 'sine');
            };

            // Initialize game
            function initGame() {
                createAnimatedClouds();
                updateUI();
                updatePowerUpIndicator();
                
                // Add keyboard shortcuts info
                console.log('🎮 Game Controls:');
                console.log('• SPACE or CLICK: Flap');
                console.log('• P: Pause/Resume');
                console.log('• R: Reset Game');
                
                gameLoop();
            }

            // Start the game
            initGame();
        </script>
    </body>
    </html>
