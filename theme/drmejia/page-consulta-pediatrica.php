<?php
/**
 * Pediatric service page. Prepared for medical and service review.
 *
 * @package DrMejia
 */

get_header();
?>

<style>
.pediatria-page .pediatria-hero { background: radial-gradient(circle at 78% 24%, var(--accent-soft) 0, transparent 30%), linear-gradient(145deg, var(--bg-soft), var(--bg)); overflow: hidden; }
.pediatria-page .pediatria-hero__grid { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr); align-items: center; gap: clamp(35px, 5vw, 80px); }
.pediatria-page .pediatria-hero .chip { margin-bottom: 24px; }
.pediatria-page .pediatria-hero h1 { max-width: 720px; font-size: clamp(43px, 5.1vw, 70px); line-height: 1.08; }
.pediatria-page .pediatria-hero .lede { max-width: 650px; }
.pediatria-page .pediatria-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 30px; }
.pediatria-page .pediatria-visual { position: relative; display: flex; align-items: center; justify-content: center; min-height: 465px; padding: 36px; border-radius: var(--r-xl); overflow: hidden; background: radial-gradient(circle at 50% 45%, #fff 0, var(--accent-soft) 54%, var(--brand-soft) 100%); border: 1px solid var(--brand-soft); box-shadow: var(--shadow-md); text-align: center; }
.pediatria-page .pediatria-visual::before, .pediatria-page .pediatria-visual::after { content: ''; position: absolute; width: 83%; aspect-ratio: 1; border: 1px solid rgba(14,58,67,.15); border-radius: 50%; }
.pediatria-page .pediatria-visual::after { width: 56%; border-color: rgba(14,58,67,.1); }
.pediatria-page .pediatria-visual__content { position: relative; z-index: 1; max-width: 340px; }
.pediatria-page .pediatria-visual__icon { display: inline-flex; align-items: center; justify-content: center; width: 76px; height: 76px; margin-bottom: 22px; border-radius: 50%; background: rgba(255,255,255,.88); color: var(--brand-deep); box-shadow: var(--shadow-sm); }
.pediatria-page .pediatria-visual__title { display: block; color: var(--brand-deep); font-size: clamp(28px, 3vw, 40px); font-weight: 700; line-height: 1.14; letter-spacing: -.025em; }
.pediatria-page .pediatria-visual__steps { display: flex; flex-wrap: wrap; justify-content: center; gap: 7px; margin-top: 24px; color: var(--brand-deep); font-size: 12px; font-weight: 700; }
.pediatria-page .pediatria-visual__steps span { padding: 8px 10px; border: 1px solid rgba(14,58,67,.12); border-radius: var(--r-pill); background: rgba(255,255,255,.8); }
.pediatria-page .pediatria-section-head { max-width: 720px; margin-bottom: 34px; }
.pediatria-page .pediatria-section-head .eyebrow { display: inline-flex; margin-bottom: 15px; }
.pediatria-page .pediatria-section-head h2 { margin: 0 0 15px; }
.pediatria-page .pediatria-section-head .lede { margin: 0; }
.pediatria-page .pediatria-services { grid-template-columns: repeat(3, minmax(0, 1fr)); }
.pediatria-page .pediatria-services .card { display: flex; flex-direction: column; gap: 14px; }
.pediatria-page .pediatria-services .card h3 { margin: 0; }
.pediatria-page .pediatria-services .card p { margin: 0; font-size: 15px; line-height: 1.7; }
.pediatria-page .pediatria-stages { background: var(--bg-soft); }
.pediatria-page .pediatria-stages__grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
.pediatria-page .pediatria-stage { padding: clamp(24px, 3vw, 34px); border: 1px solid var(--brand-soft); border-radius: var(--r-xl); background: #fff; }
.pediatria-page .pediatria-stage__number { display: block; margin-bottom: 35px; color: var(--brand); font-size: 13px; font-weight: 700; letter-spacing: .08em; }
.pediatria-page .pediatria-stage h3 { margin: 0 0 12px; }
.pediatria-page .pediatria-stage p { margin: 0; line-height: 1.75; }
.pediatria-page .pediatria-note { background: var(--brand-deep); color: #fff; border-radius: var(--r-xl); padding: clamp(30px, 5vw, 64px); display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr); gap: 28px; align-items: center; }
.pediatria-page .pediatria-note h2 { color: #fff; margin: 0 0 16px; }
.pediatria-page .pediatria-note p { margin: 0; color: rgba(255,255,255,.8); line-height: 1.8; }
.pediatria-page .pediatria-note__label { display: inline-flex; align-items: center; justify-content: center; gap: 12px; padding: 20px; border: 1px solid rgba(255,255,255,.23); border-radius: var(--r-lg); color: #fff; font-weight: 700; text-align: center; }
.pediatria-page .pediatria-family__grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, .8fr); gap: clamp(30px, 6vw, 90px); align-items: center; }
.pediatria-page .pediatria-family h2 { margin: 16px 0 22px; }
.pediatria-page .pediatria-family p { max-width: 700px; line-height: 1.8; }
.pediatria-page .pediatria-family__points { display: grid; gap: 13px; padding: clamp(22px, 4vw, 38px); border-radius: var(--r-xl); background: var(--bg-soft); border: 1px solid var(--brand-soft); }
.pediatria-page .pediatria-family__points span { display: flex; align-items: center; gap: 13px; padding: 12px 0; font-weight: 700; color: var(--brand-deep); }
.pediatria-page .pediatria-family__points span + span { border-top: 1px solid var(--brand-soft); }
.pediatria-page .pediatria-family__points svg { flex: 0 0 auto; }
.pediatria-page .pediatria-visit { background: var(--bg-soft); }
.pediatria-page .pediatria-visit__grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
.pediatria-page .pediatria-visit__step { padding: 26px; border-radius: var(--r-lg); background: #fff; border: 1px solid var(--brand-soft); }
.pediatria-page .pediatria-visit__step strong { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; margin-bottom: 20px; border-radius: 50%; color: #fff; background: var(--brand-deep); font-size: 14px; }
.pediatria-page .pediatria-visit__step h3 { margin: 0 0 12px; }
.pediatria-page .pediatria-visit__step p { margin: 0; line-height: 1.75; }
.pediatria-page .pediatria-faq { background: var(--bg-soft); }
.pediatria-page .pediatria-faq .faq-list { max-width: 900px; }
.pediatria-page .pediatria-faq .faq-list details { background: #fff; }
.pediatria-page .pediatria-cta { text-align: center; }
.pediatria-page .pediatria-cta .container { max-width: 880px; padding: clamp(32px, 5vw, 64px); border: 1px solid var(--brand-soft); border-radius: var(--r-xl); background: radial-gradient(circle at 12% 14%, var(--accent-soft), transparent 42%), linear-gradient(130deg, var(--bg-soft), #fff); box-shadow: var(--shadow-sm); }
.pediatria-page .pediatria-cta__icon { display: flex; align-items: center; justify-content: center; width: 52px; height: 52px; margin: 0 auto 22px; border-radius: 50%; background: #fff; color: var(--brand-deep); box-shadow: var(--shadow-sm); }
.pediatria-page .pediatria-cta h2 { margin-bottom: 18px; }
.pediatria-page .pediatria-cta .lede { margin: 0 auto 28px; }
.pediatria-page .pediatria-cta .pediatria-actions { justify-content: center; margin-top: 0; }
@media (max-width: 900px) {
    .pediatria-page .pediatria-hero__grid { grid-template-columns: 1fr; }
    .pediatria-page .pediatria-visual { min-height: 380px; max-width: 650px; }
    .pediatria-page .pediatria-note { grid-template-columns: 1fr; }
    .pediatria-page .pediatria-family__grid { grid-template-columns: 1fr; }
}
@media (max-width: 680px) {
    .pediatria-page .pediatria-hero h1 { font-size: clamp(38px, 10vw, 53px); }
    .pediatria-page .pediatria-visual { min-height: 320px; padding: 26px 20px; }
    .pediatria-page .pediatria-visual__icon { width: 62px; height: 62px; }
    .pediatria-page .pediatria-services { grid-template-columns: 1fr; }
    .pediatria-page .pediatria-stages__grid, .pediatria-page .pediatria-visit__grid { grid-template-columns: 1fr; }
    .pediatria-page .pediatria-stage__number { margin-bottom: 18px; }
    .pediatria-page .pediatria-actions .btn { width: 100%; justify-content: center; }
    .pediatria-page .pediatria-cta { padding-left: 20px; padding-right: 20px; }
    .pediatria-page .pediatria-cta .container { padding: 32px 18px; }
}
</style>

<div class="pediatria-page">
    <section class="page-hero pediatria-hero" aria-labelledby="pediatria-title">
        <div class="container pediatria-hero__grid">
            <div>
                <span class="chip"><?php echo drmejia_icon( 'stethoscope', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Pediatría en Managua', 'drmejia' ); ?></span>
                <h1 id="pediatria-title"><?php esc_html_e( 'Atención pediátrica para cada etapa de la niñez', 'drmejia' ); ?></h1>
                <p class="lede"><?php esc_html_e( 'Consultas por enfermedad, seguimiento del crecimiento y desarrollo, y aplicación de vacunas para niños y adolescentes. Un espacio para escuchar las inquietudes de su familia y explicar los siguientes pasos con claridad.', 'drmejia' ); ?></p>
                <div class="pediatria-actions">
                    <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Agenda tu consulta', 'drmejia' ); ?> <?php echo drmejia_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
                    <a href="#que-incluye" class="btn btn-ghost"><?php esc_html_e( 'Qué incluye la consulta', 'drmejia' ); ?></a>
                </div>
            </div>
            <div class="pediatria-visual" aria-label="<?php esc_attr_e( 'Pediatría desde los primeros días hasta la adolescencia', 'drmejia' ); ?>">
                <div class="pediatria-visual__content">
                    <span class="pediatria-visual__icon"><?php echo drmejia_icon( 'stethoscope', 34 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                    <strong class="pediatria-visual__title"><?php esc_html_e( 'Creciendo juntos, en cada etapa', 'drmejia' ); ?></strong>
                    <div class="pediatria-visual__steps"><span><?php esc_html_e( 'Recién nacidos', 'drmejia' ); ?></span><span><?php esc_html_e( 'Niñez', 'drmejia' ); ?></span><span><?php esc_html_e( 'Adolescencia', 'drmejia' ); ?></span></div>
                </div>
            </div>
        </div>
    </section>

    <section id="que-incluye" class="section" aria-labelledby="pediatria-services-title">
        <div class="container">
            <header class="pediatria-section-head">
                <span class="eyebrow"><?php esc_html_e( 'La consulta', 'drmejia' ); ?></span>
                <h2 id="pediatria-services-title"><?php esc_html_e( 'Motivos para consultar al pediatra', 'drmejia' ); ?></h2>
                <p class="lede"><?php esc_html_e( 'La pediatría acompaña tanto las preocupaciones de un momento como las preguntas que aparecen mientras los niños crecen.', 'drmejia' ); ?></p>
            </header>
            <div class="services-grid pediatria-services">
                <article class="card">
                    <span class="icon-circle"><?php echo drmejia_icon( 'stethoscope', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                    <h3 class="h4"><?php esc_html_e( 'Consulta por enfermedad', 'drmejia' ); ?></h3>
                    <p class="body"><?php esc_html_e( 'Valoración pediátrica cuando un niño presenta una enfermedad o la familia tiene una preocupación sobre su salud.', 'drmejia' ); ?></p>
                </article>
                <article class="card">
                    <span class="icon-circle"><?php echo drmejia_icon( 'baby', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                    <h3 class="h4"><?php esc_html_e( 'Crecimiento y desarrollo', 'drmejia' ); ?></h3>
                    <p class="body"><?php esc_html_e( 'Seguimiento del crecimiento y desarrollo, con tiempo para conversar sobre los cambios y las dudas de cada etapa.', 'drmejia' ); ?></p>
                </article>
                <article class="card">
                    <span class="icon-circle"><?php echo drmejia_icon( 'shield', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                    <h3 class="h4"><?php esc_html_e( 'Vacunas', 'drmejia' ); ?></h3>
                    <p class="body"><?php esc_html_e( 'Orientación y aplicación de vacunas. Consulte la disponibilidad y los detalles de la cita antes de acudir.', 'drmejia' ); ?></p>
                </article>
            </div>
        </div>
    </section>

    <section class="section pediatria-stages" aria-labelledby="pediatria-stages-title">
        <div class="container">
            <header class="pediatria-section-head">
                <span class="eyebrow"><?php esc_html_e( 'A lo largo de la niñez', 'drmejia' ); ?></span>
                <h2 id="pediatria-stages-title"><?php esc_html_e( 'Cada etapa trae preguntas diferentes', 'drmejia' ); ?></h2>
                <p class="lede"><?php esc_html_e( 'Desde los primeros días hasta la adolescencia, las familias pueden consultar por salud, crecimiento y desarrollo.', 'drmejia' ); ?></p>
            </header>
            <div class="pediatria-stages__grid">
                <article class="pediatria-stage">
                    <span class="pediatria-stage__number">01</span>
                    <h3 class="h4"><?php esc_html_e( 'Recién nacidos', 'drmejia' ); ?></h3>
                    <p><?php esc_html_e( 'Los primeros días suelen traer nuevas preguntas a la familia. La consulta permite conversar sobre la salud del bebé y las inquietudes de quienes lo cuidan.', 'drmejia' ); ?></p>
                </article>
                <article class="pediatria-stage">
                    <span class="pediatria-stage__number">02</span>
                    <h3 class="h4"><?php esc_html_e( 'Durante la niñez', 'drmejia' ); ?></h3>
                    <p><?php esc_html_e( 'El seguimiento del crecimiento y desarrollo continúa mientras aparecen otros motivos de consulta, desde una enfermedad hasta dudas sobre vacunas.', 'drmejia' ); ?></p>
                </article>
                <article class="pediatria-stage">
                    <span class="pediatria-stage__number">03</span>
                    <h3 class="h4"><?php esc_html_e( 'Adolescencia', 'drmejia' ); ?></h3>
                    <p><?php esc_html_e( 'En esta etapa también importa escuchar lo que el adolescente desea preguntar y conversar con la familia sobre sus inquietudes.', 'drmejia' ); ?></p>
                </article>
            </div>
        </div>
    </section>

    <section class="section-tight" aria-labelledby="pediatria-note-title">
        <div class="container">
            <div class="pediatria-note">
                <div>
                    <h2 id="pediatria-note-title"><?php esc_html_e( 'Pediatría y genética médica en una misma trayectoria', 'drmejia' ); ?></h2>
                    <p><?php esc_html_e( 'El Dr. Mejía es pediatra y genetista. Si su motivo de consulta está relacionado con una posible condición genética, puede indicarlo al solicitar la cita.', 'drmejia' ); ?></p>
                </div>
                <div class="pediatria-note__label"><?php echo drmejia_icon( 'heart', 25 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Una conversación clara con la familia', 'drmejia' ); ?></div>
            </div>
        </div>
    </section>

    <section class="section pediatria-family" aria-labelledby="pediatria-family-title">
        <div class="container pediatria-family__grid">
            <div>
                <span class="eyebrow"><?php esc_html_e( 'Su manera de ejercer la pediatría', 'drmejia' ); ?></span>
                <h2 id="pediatria-family-title"><?php esc_html_e( 'Escuchar al niño y a quienes lo acompañan', 'drmejia' ); ?></h2>
                <p><?php esc_html_e( 'El Dr. Mejía describe la consulta pediátrica como una conversación en la que también participan las preguntas de madres, padres y otros cuidadores. Cada familia llega con su propia historia y sus propias dudas.', 'drmejia' ); ?></p>
                <p><?php esc_html_e( 'Su propósito es explicar con claridad, tratar a las personas con amabilidad y reconocer cuándo hace falta la valoración de otro especialista.', 'drmejia' ); ?></p>
                <a class="btn-link" href="<?php echo esc_url( home_url( '/sobre/' ) ); ?>"><?php esc_html_e( 'Conocer al Dr. Mejía', 'drmejia' ); ?> <?php echo drmejia_icon( 'arrow-right', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
            </div>
            <div class="pediatria-family__points">
                <span><?php echo drmejia_icon( 'heart', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Escuchar las inquietudes', 'drmejia' ); ?></span>
                <span><?php echo drmejia_icon( 'stethoscope', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Explicar con claridad', 'drmejia' ); ?></span>
                <span><?php echo drmejia_icon( 'shield', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Reconocer los límites', 'drmejia' ); ?></span>
            </div>
        </div>
    </section>

    <section class="section pediatria-visit" aria-labelledby="pediatria-visit-title">
        <div class="container">
            <header class="pediatria-section-head">
                <span class="eyebrow"><?php esc_html_e( 'Antes de venir', 'drmejia' ); ?></span>
                <h2 id="pediatria-visit-title"><?php esc_html_e( 'Tres pasos para preparar la consulta', 'drmejia' ); ?></h2>
            </header>
            <div class="pediatria-visit__grid">
                <div class="pediatria-visit__step"><strong>1</strong><h3 class="h4"><?php esc_html_e( 'Cuente el motivo', 'drmejia' ); ?></h3><p><?php esc_html_e( 'Al solicitar la cita, indique si busca una consulta por enfermedad, seguimiento del crecimiento y desarrollo o información sobre vacunas.', 'drmejia' ); ?></p></div>
                <div class="pediatria-visit__step"><strong>2</strong><h3 class="h4"><?php esc_html_e( 'Confirme los detalles', 'drmejia' ); ?></h3><p><?php esc_html_e( 'Verifique la disponibilidad y el lugar de la visita. Si consulta por vacunas, pregunte cuáles están disponibles antes de acudir.', 'drmejia' ); ?></p></div>
                <div class="pediatria-visit__step"><strong>3</strong><h3 class="h4"><?php esc_html_e( 'Traiga sus preguntas', 'drmejia' ); ?></h3><p><?php esc_html_e( 'Anote las dudas que quiera conversar. Si tiene documentos relacionados con el motivo de consulta, pregunte al agendar si conviene llevarlos.', 'drmejia' ); ?></p></div>
            </div>
        </div>
    </section>

    <section class="section pediatria-faq" aria-labelledby="pediatria-faq-title">
        <div class="container">
            <header class="pediatria-section-head">
                <span class="eyebrow"><?php esc_html_e( 'Preguntas frecuentes', 'drmejia' ); ?></span>
                <h2 id="pediatria-faq-title"><?php esc_html_e( 'Antes de solicitar una cita', 'drmejia' ); ?></h2>
            </header>
            <div class="faq-list">
                <details class="card">
                    <summary><?php esc_html_e( '¿La consulta pediátrica es solo para niños enfermos?', 'drmejia' ); ?></summary>
                    <p class="body"><?php esc_html_e( 'No. También puede solicitar una consulta para seguimiento del crecimiento y desarrollo o para conversar sobre vacunas.', 'drmejia' ); ?></p>
                </details>
                <details class="card">
                    <summary><?php esc_html_e( '¿Atienden a recién nacidos?', 'drmejia' ); ?></summary>
                    <p class="body"><?php esc_html_e( 'Sí. Puede solicitar una consulta pediátrica para un recién nacido; confirme disponibilidad al agendar.', 'drmejia' ); ?></p>
                </details>
                <details class="card">
                    <summary><?php esc_html_e( '¿Atienden a adolescentes?', 'drmejia' ); ?></summary>
                    <p class="body"><?php esc_html_e( 'Sí. El Dr. Mejía también atiende a adolescentes.', 'drmejia' ); ?></p>
                </details>
                <details class="card">
                    <summary><?php esc_html_e( '¿Se pueden aplicar vacunas durante la visita?', 'drmejia' ); ?></summary>
                    <p class="body"><?php esc_html_e( 'La práctica incluye aplicación de vacunas. Consulte antes de reservar qué vacunas están disponibles y cómo coordinar la visita.', 'drmejia' ); ?></p>
                </details>
                <details class="card">
                    <summary><?php esc_html_e( '¿La consulta pediátrica y la consulta genética son lo mismo?', 'drmejia' ); ?></summary>
                    <p class="body"><?php esc_html_e( 'Son servicios diferentes. Si tiene dudas sobre una posible condición genética, menciónelo al solicitar la cita para orientar su solicitud.', 'drmejia' ); ?></p>
                </details>
                <details class="card">
                    <summary><?php esc_html_e( '¿La consulta pediátrica es lo mismo que el tamizaje neonatal?', 'drmejia' ); ?></summary>
                    <p class="body"><?php esc_html_e( 'No. El tamizaje neonatal es una prueba; esta página describe las consultas de pediatría. Si busca información sobre la prueba del talón, consulte', 'drmejia' ); ?> <a href="<?php echo esc_url( home_url( '/tamizaje/' ) ); ?>"><?php esc_html_e( 'Tamizaje neonatal', 'drmejia' ); ?></a>.</p>
                </details>
                <details class="card">
                    <summary><?php esc_html_e( '¿Dónde se realiza la consulta?', 'drmejia' ); ?></summary>
                    <p class="body"><?php esc_html_e( 'En el Hospital Vivian Pellas, Managua, primera torre, segundo piso, consultorio 202. Confirme su cita y el lugar exacto antes de acudir.', 'drmejia' ); ?></p>
                </details>
                <details class="card">
                    <summary><?php esc_html_e( '¿Cómo agendo una consulta pediátrica?', 'drmejia' ); ?></summary>
                    <p class="body"><?php esc_html_e( 'Puede escribir por WhatsApp o usar la página de', 'drmejia' ); ?> <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>"><?php esc_html_e( 'Contacto', 'drmejia' ); ?></a>. <?php esc_html_e( 'Indique que busca una consulta pediátrica para confirmar disponibilidad y los detalles de la cita.', 'drmejia' ); ?></p>
                </details>
            </div>
        </div>
    </section>

    <section class="section pediatria-cta" aria-labelledby="pediatria-cta-title">
        <div class="container">
            <span class="pediatria-cta__icon" aria-hidden="true"><?php echo drmejia_icon( 'heart', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
            <h2 id="pediatria-cta-title"><?php esc_html_e( '¿Hablamos de la salud de tu hijo?', 'drmejia' ); ?></h2>
            <p class="lede"><?php esc_html_e( 'Cuéntanos qué te gustaría consultar. Te ayudaremos a confirmar disponibilidad y los detalles de tu cita.', 'drmejia' ); ?></p>
            <div class="pediatria-actions">
                <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Agenda tu consulta', 'drmejia' ); ?></a>
                <a href="<?php echo esc_url( drmejia_whatsapp_url( __( 'Hola, quisiera información sobre una consulta pediátrica.', 'drmejia' ) ) ); ?>" class="btn btn-ghost" rel="noopener" target="_blank"><?php esc_html_e( 'Preguntar por WhatsApp', 'drmejia' ); ?></a>
            </div>
        </div>
    </section>
</div>

<?php get_footer(); ?>
