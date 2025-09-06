  let prevScrollPos = window.pageYOffset;
  const navbar = document.getElementById("navbar");

  window.onscroll = function () {
    const currentScrollPos = window.pageYOffset;
    if (prevScrollPos > currentScrollPos) {
      navbar.style.top = "0";
    } else {
      navbar.style.top = "-100px";
    }
    prevScrollPos = currentScrollPos;
  };


  let lastScrollTop = 0;
  const progressBar = document.getElementById('scrollProgressContainer');

  window.addEventListener('scroll', () => {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const scrollPercent = (scrollTop / docHeight) * 100;

    // Update the width of the bar
    document.getElementById('scrollProgressBar').style.width = scrollPercent + '%';

    // Show/hide based on scroll direction
    if (scrollTop > lastScrollTop) {
      // Scrolling down
      progressBar.style.top = '0'; // Show
    } else {
      // Scrolling up
      progressBar.style.top = '-10px'; // Hide above view
    }

    lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; // Prevent negative
  }); 

