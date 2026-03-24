<?php
/**
 * Template part for the Scent Quiz
 */
?>

<div id="scent-quiz" class="scent-quiz" aria-hidden="true">
    <div class="scent-quiz__overlay js-quiz-close"></div>
    
    <div class="scent-quiz__container glass-panel">
        <button class="scent-quiz__close js-quiz-close" aria-label="Cerrar">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <div class="scent-quiz__progress">
            <div class="scent-quiz__progress-bar js-quiz-progress" style="width: 0%;"></div>
        </div>

        <div class="scent-quiz__content js-quiz-steps">
            
            <!-- Step 1: Género -->
            <div class="quiz-step active" data-step="1" data-question="gender">
                <h2 class="quiz-step__title">¿Para quién es la fragancia?</h2>
                <div class="quiz-options">
                    <button class="quiz-option js-quiz-opt" data-value="masculino">
                        <div class="quiz-option__icon">👔</div>
                        <span>Para él</span>
                    </button>
                    <button class="quiz-option js-quiz-opt" data-value="femenino">
                        <div class="quiz-option__icon">👗</div>
                        <span>Para ella</span>
                    </button>
                    <button class="quiz-option js-quiz-opt" data-value="unisex">
                        <div class="quiz-option__icon">✨</div>
                        <span>Para todos</span>
                    </button>
                </div>
            </div>

            <!-- Step 2: Momento -->
            <div class="quiz-step" data-step="2" data-question="moment">
                <h2 class="quiz-step__title">¿Cuándo planeas usarla?</h2>
                <div class="quiz-options">
                    <button class="quiz-option js-quiz-opt" data-value="dia">
                        <div class="quiz-option__icon">☀️</div>
                        <span>Día luminoso</span>
                    </button>
                    <button class="quiz-option js-quiz-opt" data-value="noche">
                        <div class="quiz-option__icon">🌙</div>
                        <span>Noche elegante</span>
                    </button>
                    <button class="quiz-option js-quiz-opt" data-value="ambos">
                        <div class="quiz-option__icon">🌗</div>
                        <span>Cualquier momento</span>
                    </button>
                </div>
            </div>

            <!-- Step 3: Familia -->
            <div class="quiz-step" data-step="3" data-question="family">
                <h2 class="quiz-step__title">¿Qué notas te atraen más?</h2>
                <div class="quiz-options">
                    <button class="quiz-option js-quiz-opt" data-value="amaderado">
                        <div class="quiz-option__icon">🌲</div>
                        <span>Madera y Tierra</span>
                    </button>
                    <button class="quiz-option js-quiz-opt" data-value="citrico">
                        <div class="quiz-option__icon">🍋</div>
                        <span>Cítrico y Fresco</span>
                    </button>
                    <button class="quiz-option js-quiz-opt" data-value="floral">
                        <div class="quiz-option__icon">🌸</div>
                        <span>Flores y Pétalos</span>
                    </button>
                    <button class="quiz-option js-quiz-opt" data-value="dulce">
                        <div class="quiz-option__icon">🍯</div>
                        <span>Especiado y Dulce</span>
                    </button>
                </div>
            </div>

            <!-- Step 4: Intensidad -->
            <div class="quiz-step" data-step="4" data-question="intensity">
                <h2 class="quiz-step__title">¿Buscas una estela potente?</h2>
                <div class="quiz-options">
                    <button class="quiz-option js-quiz-opt" data-value="suave">
                        <div class="quiz-option__icon">☁️</div>
                        <span>Sutil y ligera</span>
                    </button>
                    <button class="quiz-option js-quiz-opt" data-value="moderado">
                        <div class="quiz-option__icon">💨</div>
                        <span>Moderada y equilibrada</span>
                    </button>
                    <button class="quiz-option js-quiz-opt" data-value="fuerte">
                        <div class="quiz-option__icon">🔥</div>
                        <span>Intensa y duradera</span>
                    </button>
                </div>
            </div>

            <!-- Final: Resultados -->
            <div class="quiz-step quiz-step--results js-quiz-results" data-step="5">
                <h2 class="quiz-step__title">Hemos encontrado tus almas gemelas</h2>
                <p class="quiz-step__subtitle">Basado en tus preferencias, estas fragancias de Alto Aroma son perfectas para ti:</p>
                
                <div class="quiz-results-grid js-quiz-results-container">
                    <!-- Products loaded via AJAX -->
                </div>

                <div class="quiz-actions">
                    <button class="btn btn--outline js-quiz-restart">Repetir Test</button>
                </div>
            </div>

        </div>

        <div class="scent-quiz__footer">
            <button class="btn btn--link js-quiz-prev" style="visibility: hidden;">Anterior</button>
        </div>
    </div>
</div>
