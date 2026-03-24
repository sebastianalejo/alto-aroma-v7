<?php
/**
 * Template Name: Guía de Fragancias
 * 
 * @package AltoAroma
 */

get_header(); ?>

<main id="primary" class="site-main">

    <!-- Hero de la Guía -->
    <section class="guide-hero">
        <div class="container">
            <div class="guide-hero__content animate-fade-up">
                <span class="hero__eyebrow">Domina el Arte del Perfume</span>
                <h1 class="guide-hero__title">Guía de Sensaciones</h1>
                <p class="guide-hero__subtitle">Descubre los secretos detrás de cada aroma y aprende a elegir la fragancia que mejor cuente tu historia.</p>
            </div>
        </div>
    </section>

    <!-- La Pirámide Olfativa -->
    <section class="guide-section">
        <div class="container">
            <div class="guide-grid">
                <div class="guide-image animate-fade-up">
                    <div class="pyramid-visual glass-panel">
                        <div class="pyramid-level" data-type="top">
                            <span>Notas de Salida</span>
                            <small>Primeros 15-30 min</small>
                        </div>
                        <div class="pyramid-level" data-type="heart">
                            <span>Notas de Corazón</span>
                            <small>30 min - 4 horas</small>
                        </div>
                        <div class="pyramid-level" data-type="base">
                            <span>Notas de Fondo</span>
                            <small>+8 horas</small>
                        </div>
                    </div>
                </div>
                <div class="guide-text animate-fade-right">
                    <h2 class="section-title">La Pirámide Olfativa</h2>
                    <p class="section-desc">Entender cómo se desarrolla un perfume en tu piel es clave para apreciar su complejidad.</p>
                    
                    <div class="feature-list">
                        <div class="feature-item">
                            <h3>Salida: La Primera Impresión</h3>
                            <p>Suelen ser cítricas o frutales. Son volátiles y despiertan tus sentidos instantáneamente.</p>
                        </div>
                        <div class="feature-item">
                            <h3>Corazón: El Alma del Perfume</h3>
                            <p>Definen la identidad de la fragancia. Aparecen cuando la salida se calma, revelando flores o especias.</p>
                        </div>
                        <div class="feature-item">
                            <h3>Fondo: La Estela Final</h3>
                            <p>Son las notas que perduran. Maderas, almizcles y resinas que se funden con tu química personal por horas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cómo Aplicar -->
    <section class="guide-section glass-bg">
        <div class="container">
            <h2 class="section-title text-center">El Arte de la Aplicación</h2>
            <div class="apply-grid">
                <div class="apply-card glass-panel animate-fade-up">
                    <div class="apply-card__icon">📍</div>
                    <h3>Puntos de Pulso</h3>
                    <p>Aplica en muñecas, cuello, detrás de las orejas y en el pliegue del codo. El calor corporal activa el perfume.</p>
                </div>
                <div class="apply-card glass-panel animate-fade-up" style="animation-delay: 0.2s;">
                    <div class="apply-card__icon">🚫</div>
                    <h3>No Frotes</h3>
                    <p>Frotar las muñecas rompe las moléculas y altera el desarrollo natural de las notas de salida.</p>
                </div>
                <div class="apply-card glass-panel animate-fade-up" style="animation-delay: 0.4s;">
                    <div class="apply-card__icon">💧</div>
                    <h3>Hidratación</h3>
                    <p>Un perfume sobre piel hidratada dura el doble. Usa una crema sin olor antes de aplicar tu fragancia.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Conservación -->
    <section class="guide-section">
        <div class="container text-center">
            <h2 class="section-title">Conserva tu Tesoro</h2>
            <p class="section-desc mx-auto" style="max-width: 600px;">Para que tu fragancia mantenga su pureza, evita la luz directa, la humedad del baño y las temperaturas variables. Guárdalas en su caja original en un lugar fresco y seco.</p>
        </div>
    </section>

    <!-- CTA Final -->
    <section class="guide-cta">
        <div class="container text-center">
            <h2 class="cta-title">¿Listo para encontrar tu nota perfecta?</h2>
            <div class="btn-group">
                <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="btn btn--primary">Explorar Catálogo</a>
                <button class="btn btn--outline js-quiz-open">Hacer el Test</button>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
