<footer class="footer">
    <div class="footer-content">
        <img src="./assets/img/Logo-Ravago.png" alt="">
        <p>Your Complete Lifting & Transport Solutions Provider</p>
        <p>Follow us on our socials.</p>

        <div class="icons">
            <a href="https://www.facebook.com/ravagocranes" target="_blank" style="font-size:2rem;"><i class='bx bxl-facebook-circle'></i></a>
            <!-- <a href="mailto:example@example.com" target="_blank" style="font-size:2rem;"><i class='bx bxs-envelope'></i></a> -->
            <a href="https://www.youtube.com/@ravagocranesphilippines8822" target="_blank" style="font-size:2rem;"><i class='bx bxl-youtube'></i></a>
        </div>
    </div>

    <div class="footer-content">
        <h4>Head Office</h4>
        <li>
            <i class='bx bx-current-location'></i> 88 C3 Road, Kaunlaran Village, Caloocan City, Metro Manila 1409, Philippines
        </li>
    </div>

    <div class="footer-content">
        <h4>Cellphone</h4>
        <li><i class='bi bi-phone'></i> +63 (939) 9372712</li>
        <li><i class='bi bi-phone'></i> +63 (947) 9961204</li>
        <li><i class='bi bi-phone'></i> +63 (947) 9961205</li>
        <li><i class='bi bi-phone'></i> +63 (917) 8695034</li>
        <li><i class='bi bi-phone'></i> +63 (917) 5372140</li>
    </div>

    <div class="footer-content">
        <h4>Trunkline</h4>
        <li><i class='bx bxs-phone'></i> +632 8981 6200</li>
    </div>
</footer>
<script src="./assets/libs/bootstrap.bundle.min.js"></script>
<script src="./assets/libs/jquery.min.js"></script>
<script src="./assets/libs/aos.js"></script>
<script src="./assets/libs/sweetalert2.all.min.js"></script>
<script src="./assets/libs/splide.min.js"></script>
<script>
    AOS.init();
    $(document).ready(function() {

        // Get the navbar element
        let navbar = document.querySelector('header');
        let links = navbar.querySelectorAll('nav ul li a');
        links = [...links]

        let hamburgerDivs = document.querySelectorAll('.hamburger div');
        hamburgerDivs = [...hamburgerDivs]

        let logoLight = document.querySelector('#logo-light')
        let logoDark = document.querySelector('#logo-dark')

        let header = document.querySelector('header')

        // Function to check scroll position and toggle the background class
        function toggleNavbarBackground() {
            let screenWidth = window.innerWidth;
            if (window.scrollY > 20) {
                navbar.classList.add('scrolled'); // Add the 'scrolled' class when scrolling
                navbar.classList.remove('not-scrolled')
                // Change the color of all <a> elements to black
                links.forEach(link => {
                    if (screenWidth > 1080) {
                        link.classList.add('a-scrolled') // Set color to black
                    } else {
                        link.classList.remove('a-scrolled') // Set color to black
                    }
                });

                logoLight.classList.add('d-none')
                logoDark.classList.remove('d-none')

                hamburgerDivs.forEach(div => {
                    div.classList.add('hamburger-scrolled')
                    div.classList.remove('hamburger-not-scrolled')
                })

                if (`<?= $current_page ?>` == 'index.php') {
                    header.classList.remove('bg-transparent')
                } else {
                    header.classList.add('scrolled')
                    header.style.boxShadow = "0 3px 30px rgba(90, 90, 90, 0.2)"
                }
            } else {
                navbar.classList.remove('scrolled');

                links.forEach(link => {
                    link.classList.remove('a-scrolled');
                });

                logoLight.classList.remove('d-none')
                logoDark.classList.add('d-none')

                hamburgerDivs.forEach(div => {
                    div.classList.remove('hamburger-scrolled')
                    div.classList.add('hamburger-not-scrolled')
                })

                if (`<?= $current_page ?>` != 'index.php') {
                    header.classList.add('bg-white')
                    header.style.boxShadow = "0 1px 1px rgba(90, 90, 90, 0.2)"

                    // Change the color of all <a> elements to black
                    links.forEach(link => {
                        if (screenWidth > 1080) {
                            link.classList.add('a-scrolled') // Set color to black
                        } else {
                            link.classList.remove('a-scrolled') // Set color to black
                        }
                    });

                    logoLight.classList.add('d-none')
                    logoDark.classList.remove('d-none')

                    hamburgerDivs.forEach(div => {
                        div.classList.add('hamburger-scrolled')
                        div.classList.remove('hamburger-not-scrolled')
                    })
                } else {
                    header.classList.add('not-scrolled')
                }
            }
        }

        // Listen for the scroll event and call the function
        window.addEventListener('scroll', toggleNavbarBackground);
        window.addEventListener("resize", toggleNavbarBackground);


        // Initial check to handle the case when the page is loaded
        toggleNavbarBackground();


        // Get the button
        const scrollToTopBtn = document.getElementById('scrollToTopBtn');

        if (scrollToTopBtn) {
            // When the user scrolls down 200px from the top of the document, show the button
            window.onscroll = function() {
                if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
                    scrollToTopBtn.style.display = 'block';
                } else {
                    scrollToTopBtn.style.display = 'none';
                }
            };

            // When the user clicks the button, scroll to the top of the document
            scrollToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth' // This makes the scrolling smooth
                });
            });
        }

        document.getElementById("nav_check").addEventListener("click", function() {
            var overlay = document.getElementById("overlay");
            var navCheck = document.getElementById("nav_check");

            // Check if the display value of #overlay is 'block'
            if (getComputedStyle(overlay).display === "block") {
                overlay.style.display = "none";
                navCheck.checked = false;
            } else {
                overlay.style.display = "block";
            }
        });

        document.getElementById("overlay").addEventListener("click", function() {
            var overlay = document.getElementById("overlay");
            var navCheck = document.getElementById("nav_check");

            overlay.style.display = "none";
            navCheck.checked = false;
        });

        <?php if ($current_page == 'contact.php') { ?>
            grecaptcha.ready(function() {
                grecaptcha.execute(
                    '6LeiObEqAAAAAFUYHgQR-WgHOMPXfUC-HHjxpO4I', {
                        action: 'submit'
                    }
                ).then(function(token) {
                    document.getElementById('recaptcha_token').value = token;
                });
            });
        <?php } ?>

        // SweetAlert2
        function swal(title, text, icon) {
            Swal.fire({
                title,
                text,
                icon
            });
        }

        $('#email-form-btn').click(function(e) {
            if ($('#email-form')[0].checkValidity()) {
                e.preventDefault();

                const name = $('#name').val();
                const email = $('#email').val();
                const phone = $('#phone').val();
                const message = $('#message').val();
                const recaptcha_token = $('#recaptcha_token').val();

                // Show the modal
                $('#confirmationModal').modal('show');

                $('#confirm-submit').click(function() {
                    $('#confirmationModal').modal('hide')
                    $('#loading-modal').modal('show')
                    $('#email-form-btn').attr('disabled', true)

                    $.ajax({
                        url: 'assets/php/action.php',
                        method: 'POST',
                        // data: `${$('#email-form').serialize()}&action=send_email`,
                        data: {
                            name,
                            email,
                            phone,
                            message,
                            recaptcha_token,
                            action: 'send_email'
                        },
                        success: res => {
                            console.log(res)
                            res = JSON.parse(res)

                            if (res.success) {
                                swal('Message sent!', res.msg, 'success')
                                $('#email-form')[0].reset()
                            } else {
                                swal('Oops!', res.msg, 'error')
                            }

                            $('#loading-modal').modal('hide')
                            $('#email-form-btn').attr('disabled', false)
                        }
                    })
                })

            }
        })

        $('body').on('click', '.modal-pic-trigger', function() {
            let imgSrc = $(this).attr('src')

            $('#modal-image').attr('src', imgSrc)
        })

        <?php if ($current_page == 'projects.php') { ?>
            let dataCount = 12
            let projectsPerPage = 12
            let offset = 12

            $('#load-more-projects-btn').click(function() {
                let projects = JSON.parse('<?= json_encode($projects) ?>')

                let newLoadedProjects = projects.slice(offset, offset + projectsPerPage)
                let projectsMapped = newLoadedProjects.map(proj => `
                            <div class="project" data-aos="fade-up" data-aos-duration="800" data-aos-once="true" data-aos-delay="200">
                                <a href="project.php?project-id=${proj.id}">
                                    <div class="overflow-hidden group">
                                        <div class="position-absolute text-white" style="max-width:15rem;z-index:20;top:50%;left:50%;transform:translate(-50%,-50%);">
                                            <p class="roboto-medium text-center d-none d-md-block" style="font-size:1.5rem;line-height:2rem;">${proj.name}</p>
                                        <p class="roboto-medium text-center d-block d-md-none" style="font-size:1rem;line-height:1.3rem;">${proj.name}</p>
                                            <div class="bg-white w-100" style="margin-top:0.5rem;height:2px;"></div>
                                        </div>
                                        <div class="bg-black position-absolute object-fit-cover w-100 h-100 group-hover:opacity-50" style="z-index:10;"></div>
                                        <div class="w-100 position-relative group-hover:scale-105" style="aspect-ratio:1/1;">
                                            <img src="${proj.mainPic}" alt="lifting pic" class="object-fit-cover w-100 h-100">
                                        </div>
                                    </div>
                                </a>
                            </div>`)
                let projectsJoined = projectsMapped.join('')
                $('.projects-wrapper').append(projectsJoined)

                dataCount += newLoadedProjects.length
                offset += 12

                if (dataCount >= projects.length) {
                    $('#load-more-projects-btn').removeClass('d-block')
                    $('#load-more-projects-btn').addClass('d-none')
                }

            })
        <?php } ?>

        // Certificates Modal
        $('body').on('click', '.iso-card-anchor', function(e) {
            e.preventDefault()
            let certSrc = $(this).attr('src')

            $('#cert-modal-image').attr('src', certSrc)
            $('#cert-img-modal').modal('show')
        })


    })
</script>
<?php
// if ($current_page == 'contact.php') { 
?>
<!-- <script src="https://www.google.com/recaptcha/api.js" async defer></script> -->
<!-- Include reCAPTCHA v3 Script -->
<!-- <script src="https://www.google.com/recaptcha/api.js?render=6LeiObEqAAAAAFUYHgQR-WgHOMPXfUC-HHjxpO4I"></script> -->
<?php
// } 
?>

</body>

</html>