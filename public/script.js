// ==========================
// Year Display
// ==========================
$(document).ready(function() {
  const year = new Date().getFullYear();
  $(".year").text(year);
});

// ==========================
// Mobile Menu Toggle
// ==========================
$(document).ready(function() {
  const $menuToggle = $("#menuToggle");
  const $navLinks = $("#navLinks");
  const $navbar = $(".navbar");

  if ($menuToggle.length && $navLinks.length) {
    const closeMenu = () => {
      $menuToggle.removeClass("active");
      $navLinks.removeClass("active");
      $("body").removeClass("menu-open");
    };

    $menuToggle.on("click", function(e) {
      e.stopPropagation();
      $menuToggle.toggleClass("active");
      $navLinks.toggleClass("active");
      $("body").toggleClass("menu-open");
    });

    $(".nav-links a").on("click", closeMenu);

    $(document).on("click", function(e) {
      if (!$navbar.is(e.target) && $navbar.has(e.target).length === 0) {
        closeMenu();
      }
    });

    $(window).on("resize", function() {
      if ($(this).width() > 768) closeMenu();
    });
  }
});

// ==========================
// Mobile Menu (Advanced Toggle)
// ==========================
$(document).ready(function() {
  const $mobileMenuButton = $("#mobile-menu-button");
  const $mobileMenu = $("#mobile-menu");
  const $menuBackdrop = $("#mobile-menu-backdrop");
  const $menuIcon = $("#menu-icon");
  const $closeIcon = $("#close-icon");

  const toggleMobileMenu = () => {
    const isOpen = $mobileMenu.hasClass("open");
    $mobileMenu.toggleClass("open", !isOpen);
    $menuBackdrop.toggleClass("hidden", isOpen);
    $menuIcon.toggleClass("hidden", !isOpen);
    $closeIcon.toggleClass("hidden", isOpen);
    $("body").css("overflow", isOpen ? "auto" : "hidden");
  };

  $mobileMenuButton?.on("click", toggleMobileMenu);
  $menuBackdrop?.on("click", toggleMobileMenu);
  $("#mobile-menu a").on("click", toggleMobileMenu);

  $(document).on("keydown", function(e) {
    if (e.key === "Escape" && $mobileMenu.hasClass("open")) {
      toggleMobileMenu();
    }
  });
});

// ==========================
// Intro Section Animation
// ==========================
$(document).ready(function() {
  const $introSection = $(".introsection");
  if (!$introSection.length) return;

  const $heading = $introSection.find("h2");
  const $divider = $introSection.find(".w-24.h-1");
  const $subtitle = $introSection.find(".text-xl.text-gray-600");
  const $contentBox = $introSection.find(".bg-gray-50");
  const $paragraphs = $contentBox?.find("p");

  const elements = [$heading, $divider, $subtitle, $contentBox];
  elements.forEach(($el) => {
    if ($el.length) {
      $el.addClass("opacity-0 translate-y-8");
      $el.css("transition", "opacity 0.6s ease-out, transform 0.6s ease-out");
    }
  });

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          setTimeout(() => $heading?.removeClass("opacity-0 translate-y-8"), 100);
          setTimeout(() => $divider?.removeClass("opacity-0 translate-y-8"), 250);
          setTimeout(() => $subtitle?.removeClass("opacity-0 translate-y-8"), 400);
          setTimeout(() => $contentBox?.removeClass("opacity-0 translate-y-8"), 550);

          $paragraphs?.each(function(index) {
            const $p = $(this);
            $p.addClass("opacity-0 translate-y-4");
            $p.css("transition", "opacity 0.5s ease-out, transform 0.5s ease-out");
            setTimeout(() => {
              $p.removeClass("opacity-0 translate-y-4");
            }, 700 + index * 150);
          });

          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.1, rootMargin: "0px 0px -50px 0px" }
  );

  observer.observe($introSection[0]);
});

// ==========================
// Contact Form Submission
// ==========================
// ==========================
// Contact Form Submission
// ==========================
$(document).ready(function() {
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const $submitButton = $form.find('button[type="submit"]');
        const $formMessage = $('#form-message');
        const originalText = $submitButton.html();
        
        // Store the original button state for reliable restoration
        const originalButtonState = {
            html: originalText,
            disabled: $submitButton.prop('disabled')
        };
        
        // Show loading state
        $submitButton.html(`
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Sending...
        `).prop('disabled', true);
        
        // Clear and hide previous messages
        $formMessage.hide().removeClass('bg-green-100 text-green-700 bg-red-100 text-red-700 border-green-200 border-red-200').empty();
        
        // Add a small delay to ensure the loading state is visible
        setTimeout(() => {
            // Submit form via AJAX
            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                data: $form.serialize(),
                dataType: 'json',
                timeout: 15000, // 15 second timeout
                success: function(response) {
                    if (response.success) {
                        $formMessage
                            .addClass('bg-green-100 text-green-700 border border-green-200')
                            .html(`
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-green-400 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    <span>${response.message}</span>
                                </div>
                            `)
                            .show();
                        
                        $form.trigger('reset');
                    } else {
                        // Handle server-side validation errors
                        showErrorMessage(response.errors || 'An unexpected error occurred.');
                    }
                },
                error: function(xhr, status, error) {
                    let errorMessage = 'Network error. Please check your connection and try again.';
                    
                    if (status === 'timeout') {
                        errorMessage = 'Request timed out. Please try again.';
                    } else if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMessage = xhr.responseJSON.errors;
                    } else if (xhr.status === 500) {
                        errorMessage = 'Server error. Please try again later.';
                    } else if (xhr.status === 404) {
                        errorMessage = 'Contact endpoint not found. Please refresh the page and try again.';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    
                    showErrorMessage(errorMessage);
                },
                complete: function() {
                    // Always reset button state, regardless of success/error
                    resetButtonState();
                    
                    // Scroll to message if it's visible
                    if ($formMessage.is(':visible')) {
                        $('html, body').animate({
                            scrollTop: $formMessage.offset().top - 100
                        }, 500);
                    }
                }
            });
        }, 100);
        
        /**
         * Show error message
         */
        function showErrorMessage(message) {
            $formMessage
                .addClass('bg-red-100 text-red-700 border border-red-200')
                .html(`
                    <div class="flex items-start">
                        <svg class="h-5 w-5 text-red-400 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                        <div>
                            <strong class="font-semibold">Unable to send message</strong>
                            <div class="mt-1 text-sm">${message}</div>
                        </div>
                    </div>
                `)
                .show();
        }
        
        /**
         * Reset button to original state
         */
        function resetButtonState() {
            $submitButton.html(originalButtonState.html).prop('disabled', originalButtonState.disabled);
            
            // Force remove any leftover loading classes or attributes
            $submitButton.find('.animate-spin').remove();
            $submitButton.attr('disabled', originalButtonState.disabled);
        }
    });
    
    // Additional safety: reset button if user navigates away
    $(window).on('beforeunload', function() {
        const $submitButton = $('#contactForm').find('button[type="submit"]');
        if ($submitButton.prop('disabled')) {
            $submitButton.prop('disabled', false).html('Send Message');
        }
    });
});

// ==========================
// Hero Image Slider
// ==========================
$(document).ready(function() {
  const $slides = $(".hero-image");
  if (!$slides.length) return;

  let currentSlide = 0;
  const totalSlides = $slides.length;

  const showSlide = (index) => {
    $slides.removeClass("active");
    $slides.eq(index).addClass("active");
  };

  const nextSlide = () => {
    currentSlide = (currentSlide + 1) % totalSlides;
    showSlide(currentSlide);
  };

  setInterval(nextSlide, 5000);
});

// ==========================
// Scroll Animations
// ==========================
$(document).ready(function() {
  const $animatedElements = $(".animate-fadeInUp, .animate-slideInRight");
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          $(entry.target).css({
            "opacity": "1",
            "transform": "translateY(0)"
          });
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.1, rootMargin: "0px 0px -50px 0px" }
  );

  $animatedElements.each(function() {
    $(this).css({
      "opacity": "0",
      "transform": "translateY(20px)"
    });
    observer.observe(this);
  });
});

// ==========================
// Contact Form Submission (Enhanced)
// ==========================
$(document).ready(function() {
  const $contactForm = $('#contactForm');
  const $formMessage = $('#form-message');

  if ($contactForm.length) {
    $contactForm.on('submit', function(e) {
      e.preventDefault();
      
      // Get form data
      const formData = new FormData(this);
      const data = Object.fromEntries(formData);
      
      // Show loading state
      const $submitButton = $contactForm.find('button[type="submit"]');
      const originalText = $submitButton.html();
      $submitButton.html('Sending...').prop('disabled', true);
      
      // Simulate form submission (replace with actual API call)
      setTimeout(() => {
        // send the data to your server

        // Show success message
        $formMessage
          .removeClass('hidden')
          .attr('class', 'mt-4 p-4 bg-green-100 text-green-700 rounded-lg')
          .html('Thank you for your message! We will get back to you soon.');

        // Reset form
        $contactForm.trigger("reset");

        // Reset button
        $submitButton.html(originalText).prop('disabled', false);

        // Scroll to message
        $('html, body').animate({
          scrollTop: $formMessage.offset().top - 100
        }, 500);
      }, 1500);
    });
  }
});

// ==========================
// Serial Number Verification Form
// ==========================
$(document).ready(function() {
  $('#serialVerifyForm').on('submit', function(e) {
    e.preventDefault();
    
    const $form = $(this);
    const $submitBtn = $('#submitBtn');
    const $submitText = $('#submitText');
    const $loadingSpinner = $('#loadingSpinner');
    const $responseMessage = $('#responseMessage');
    const serialNumber = $('#serialNumber').val().trim();
    
    if (!serialNumber) {
      showMessage('Please enter a serial number', 'error');
      return;
    }
    
    // Show loading state
    $submitBtn.prop('disabled', true);
    $submitText.hide();
    $loadingSpinner.show();
    $responseMessage.hide().empty();
    
    $.ajax({
      url: '/confirm_sno',
      method: 'POST',
      data: {
        serialnumber: serialNumber,
        _token: $('input[name="_token"]').val()
      },
      dataType: 'json',
      success: function(response) {
        console.log('Success response:', response);
        
        // Hide loading state
        $submitBtn.prop('disabled', false);
        $submitText.show();
        $loadingSpinner.hide();
        
        if (response.success) {
          // Success case - serial number exists
          showMessage(
            `<strong>${response.success}</strong><br>
             Serial Number: ${response.data.serial_number}<br>
             Description: ${response.data.description}`,
            'success'
          );
          $('#serialnumber').val('');
        } else if (response.errors) {
          // Error case - serial number doesn't exist
          showMessage(response.errors, 'error');
        } else {
          // Unexpected response format
          showMessage('Unexpected response from server', 'error');
        }
      },
      error: function(xhr, status, error) {
        console.error('AJAX Error:', error);
        console.log('XHR response:', xhr.responseText);
        
        // Hide loading state
        $submitBtn.prop('disabled', false);
        $submitText.show();
        $loadingSpinner.hide();
        
        let errorMessage = 'Network error. Please check your connection and try again.';
        
        // Try to parse error response
        if (xhr.responseText) {
          try {
            const errorResponse = JSON.parse(xhr.responseText);
            if (errorResponse.errors) {
              errorMessage = errorResponse.errors;
            } else if (errorResponse.message) {
              errorMessage = errorResponse.message;
            }
          } catch (e) {
            // If not JSON, use the raw response
            errorMessage = xhr.responseText || errorMessage;
          }
        }
        
        showMessage(errorMessage, 'error');
      }
    });
  });
  
  function showMessage(message, type) {
    const $responseMessage = $('#responseMessage');
    const icon = type === 'success' ? 
      '<svg class="h-5 w-5 text-green-400 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>' :
      '<svg class="h-5 w-5 text-red-400 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>';
    
    const bgColor = type === 'success' ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200';
    const textColor = type === 'success' ? 'text-green-700' : 'text-red-700';
    
    $responseMessage.html(`
      <div class="${bgColor} border border-solid rounded-lg p-4">
        <div class="flex items-start">
          ${icon}
          <div class="${textColor} text-sm">${message}</div>
        </div>
      </div>
    `).show();
  }
});