<?php get_header(); ?>
<?php
$front_id = get_option('page_on_front');
$campos = get_fields($front_id); // pega todos os campos dessa página
?>
<main id="content" class="front-page" role="main">

    <section class="introduction">
        <div class="bg2">
            <img src="<?php echo get_template_directory_uri() ?>/assets/images/BG2.png" alt="image">
        </div>
        <div class="container">
            <div class="text">
                <h1><?php echo esc_html($campos['titulo_introducao']); ?></h1>
                <h2><?php echo esc_html($campos['subtitulo_introducao']); ?></h2>
                <h6><?php echo esc_html($campos['descricao_introducao']); ?></h6>
                <button class="bnt-to-do-list"> <?php echo esc_html($campos['botao_introducao'] ?? 'Meet the to-do list'); ?></button>
            </div>

            <img src="<?php echo esc_url($campos['image_introducao']['url']); ?>" alt="imagen">

        </div>
    </section>


    <section class="to-do">
        <div class="container">
            <h1><?php echo esc_html($campos['list_title']); ?></h1>
            <h4><?php echo esc_html($campos['list_text']); ?></h4>
        </div>
    </section>

    <section class="plan">

        <div class="card">
            <div class="price">
                <h1><?php echo esc_html($campos['basic_price']); ?></h1>
                <h2><?php echo esc_html($campos['basic_title']); ?></h2>
                <b><?php echo esc_html($campos['basic_subtitle']); ?></b>
            </div>

            <div class="container">
                <ul>
                    <li><?php echo esc_html($campos['basic_benefit_1']); ?></li>
                    <li><?php echo esc_html($campos['basic_benefit_2']); ?></li>
                    <li><?php echo esc_html($campos['basic_benefit_3']); ?></li>
                    <li><?php echo esc_html($campos['basic_benefit_4']); ?></li>
                    <li><?php echo esc_html($campos['basic_benefit_5']); ?></li>
                </ul>
            </div>

            <button>get in touch</button>
        </div>

         <div class="card">
            <div class="price">
                <h1><?php echo esc_html($campos['pro_price']); ?></h1>
                <h2><?php echo esc_html($campos['pro_title']); ?></h2>
                <b><?php echo esc_html($campos['pro_subtitle']); ?></b>
            </div>

            <div class="container">
                <ul>
                    <li><?php echo esc_html($campos['pro_benefit_1']); ?></li>
                    <li><?php echo esc_html($campos['pro_benefit_2']); ?></li>
                    <li><?php echo esc_html($campos['pro_benefit_3']); ?></li>
                    <li><?php echo esc_html($campos['pro_benefit_4']); ?></li>
                    <li><?php echo esc_html($campos['pro_benefit_5']); ?></li>
                </ul>
            </div>

            <button>get in touch</button>
        </div>
        <div class="lateral">
            <img src="<?php echo get_template_directory_uri() ?>/assets/images/lateral.png" alt="image">
        </div>
    </section>


    <div class="carousel">
        <div class="bg">
            <h1>good things</h1>
        </div>
        <div class="carousel-track">
            <div class="slide">
                <img class="icone-coopers" src="<?php echo get_template_directory_uri() ?>/assets/images/icone-coopers.png" alt="">
                <img src="<?php echo get_template_directory_uri() ?>/assets/images/Image.png">
                <div class="function"> function</div>
                <h1>Organize your daily job enhance your life performance</h1>
                <b>read more</b>
            </div>
            <div class="slide">
                <img class="icone-coopers" src="<?php echo get_template_directory_uri() ?>/assets/images/icone-coopers.png" alt="">
                <img src="<?php echo get_template_directory_uri() ?>/assets/images/Image1.png">
                <div class="function"> function</div>
                <h1>Organize your daily job enhance your life performance</h1>
                <b>read more</b>
            </div>
            <div class="slide">
                <img class="icone-coopers" src="<?php echo get_template_directory_uri() ?>/assets/images/icone-coopers.png" alt="">
                <img src="<?php echo get_template_directory_uri() ?>/assets/images/Image2.png">
                <div class="function"> function</div>
                <h1>Organize your daily job enhance your life performance</h1>
                <b>read more</b>
            </div>
            <div class="slide">
                <img class="icone-coopers" src="<?php echo get_template_directory_uri() ?>/assets/images/icone-coopers.png" alt="">
                <img src="<?php echo get_template_directory_uri() ?>/assets/images/Image.png">
                <div class="function"> function</div>
                <h1>Organize your daily job enhance your life performance</h1>
                <b>read more</b>
            </div>
            <div class="slide">
                <img class="icone-coopers" src="<?php echo get_template_directory_uri() ?>/assets/images/icone-coopers.png" alt="">
                <img src="<?php echo get_template_directory_uri() ?>/assets/images/Image1.png">
                <div class="function"> function</div>
                <h1>Organize your daily job enhance your life performance</h1>
                <b>read more</b>
            </div>
            <div class="slide">
                <img class="icone-coopers" src="<?php echo get_template_directory_uri() ?>/assets/images/icone-coopers.png" alt="">
                <img src="<?php echo get_template_directory_uri() ?>/assets/images/Image2.png">
                <div class="function"> function</div>
                <h1>Organize your daily job enhance your life performance</h1>
                <b>read more</b>
            </div>
            <div class="slide">
                <img class="icone-coopers" src="<?php echo get_template_directory_uri() ?>/assets/images/icone-coopers.png" alt="">
                <img src="<?php echo get_template_directory_uri() ?>/assets/images/Image.png">
                <div class="function"> function</div>
                <h1>Organize your daily job enhance your life performance</h1>
                <b>read more</b>
            </div>
            <div class="slide">
                <img class="icone-coopers" src="<?php echo get_template_directory_uri() ?>/assets/images/icone-coopers.png" alt="">
                <img src="<?php echo get_template_directory_uri() ?>/assets/images/Image1.png">
                <div class="function"> function</div>
                <h1>Organize your daily job enhance your life performance</h1>
                <b>read more</b>
            </div>
            <div class="slide">
                <img class="icone-coopers" src="<?php echo get_template_directory_uri() ?>/assets/images/icone-coopers.png" alt="">
                <img src="<?php echo get_template_directory_uri() ?>/assets/images/Image2.png">
                <div class="function"> function</div>
                <h1>Organize your daily job enhance your life performance</h1>
                <b>read more</b>
            </div>

        </div>

        <div class="carousel-dots"></div>
    </div>


    <section class="forms">
        <form action="">
            <div class="form-header">
                <img src="<?php echo get_template_directory_uri() ?>/assets/images/image3.png" alt="profile" class="profile-img">
                <div class="obj"></div>
            </div>
            <div class="title-icon">
                <div class="icon-box">
                    <img src="<?php echo get_template_directory_uri() ?>/assets/images/icon-mail.png" alt="">
                </div>
                <div class="title-text">
                    <span>GET IN</span><br>
                    <strong>TOUCH</strong>
                </div>
            </div>

            <label for="fname">Your name</label>
            <input type="text" id="fname" name="name" placeholder="type your name here..." required>

            <div class="flex-row">
                <div class="input-group">
                    <label for="email">Email*</label>
                    <input type="email" id="email" name="email" placeholder="example@example.com" required>
                </div>
                <div class="input-group">
                    <label for="telephone">Telephone*</label>
                    <input type="tel" id="telephone" name="telephone" placeholder="( )_____-____" required>
                </div>
            </div>

            <label for="message">Message*</label>
            <textarea id="message" name="message" rows="4" placeholder="Type what you want to say to us" required></textarea>

            <input type="submit" value="SEND NOW" class="btn-submit">
        </form>
    </section>

    <?php get_footer(); ?>
    <script>
        const track = document.querySelector('.carousel-track');
        const dotsContainer = document.querySelector('.carousel-dots');
        const slides = document.querySelectorAll('.slide');

        let currentIndex = 0;
        let slidesPerPage = 3;

        function updateSlidesPerPage() {
            if (window.innerWidth <= 768) {
                slidesPerPage = 1;
            } else {
                slidesPerPage = 3;
            }
        }

        function createDots() {
            dotsContainer.innerHTML = '';
            const pages = Math.ceil(slides.length / slidesPerPage);
            for (let i = 0; i < pages; i++) {
                const dot = document.createElement('span');
                dot.classList.add('dot');
                if (i === 0) dot.classList.add('active');
                dot.dataset.index = i;
                dot.addEventListener('click', () => goToSlide(i));
                dotsContainer.appendChild(dot);
            }
        }

        function goToSlide(index) {
            currentIndex = index;
            const slideWidth = slides[0].getBoundingClientRect().width;
            track.style.transform = `translateX(-${index * slidesPerPage * slideWidth}px)`;
            updateDots();
        }

        function updateDots() {
            const dots = dotsContainer.querySelectorAll('.dot');
            dots.forEach(dot => dot.classList.remove('active'));
            dots[currentIndex]?.classList.add('active');
        }

        // Swipe / Drag
        let startX = 0;
        let isDragging = false;

        track.addEventListener('mousedown', e => {
            isDragging = true;
            startX = e.pageX;
        });

        track.addEventListener('mouseup', e => {
            if (!isDragging) return;
            isDragging = false;
            const diff = e.pageX - startX;
            if (diff < -50 && currentIndex < dotsContainer.children.length - 1) {
                goToSlide(currentIndex + 1);
            } else if (diff > 50 && currentIndex > 0) {
                goToSlide(currentIndex - 1);
            }
        });

        track.addEventListener('touchstart', e => {
            startX = e.touches[0].clientX;
        });

        track.addEventListener('touchend', e => {
            const diff = e.changedTouches[0].clientX - startX;
            if (diff < -50 && currentIndex < dotsContainer.children.length - 1) {
                goToSlide(currentIndex + 1);
            } else if (diff > 50 && currentIndex > 0) {
                goToSlide(currentIndex - 1);
            }
        });

        window.addEventListener('resize', () => {
            const oldSlidesPerPage = slidesPerPage;
            updateSlidesPerPage();
            if (oldSlidesPerPage !== slidesPerPage) {
                createDots();
                goToSlide(0);
            }
        });

        // Inicializa
        updateSlidesPerPage();
        createDots();
        goToSlide(0);
    </script>