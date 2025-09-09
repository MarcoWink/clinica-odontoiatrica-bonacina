import { gsap } from 'gsap';

class AnimationService {
  constructor() {
    this.timeline = gsap.timeline();
  }

  // Page transitions
  pageEnter(element, done) {
    if (!element) {
      console.warn('GSAP pageEnter: element is null');
      if (done) done();
      return;
    }

    gsap.fromTo(element, 
      { 
        opacity: 0, 
        x: 30,
        scale: 0.95
      },
      { 
        opacity: 1, 
        x: 0,
        scale: 1,
        duration: 0.5,
        ease: "power2.out",
        onComplete: done
      }
    );
  }

  pageLeave(element, done) {
    if (!element) {
      console.warn('GSAP pageLeave: element is null');
      if (done) done();
      return;
    }

    gsap.to(element, {
      opacity: 0,
      x: -30,
      scale: 0.95,
      duration: 0.3,
      ease: "power2.in",
      onComplete: done
    });
  }

  // Card animations
  cardHover(element) {
    if (!element) {
      console.warn('GSAP cardHover: element is null');
      return;
    }

    gsap.to(element, {
      y: -5,
      scale: 1.02,
      duration: 0.3,
      ease: "power2.out",
      boxShadow: "0 20px 40px rgba(0,0,0,0.1)"
    });
  }

  cardHoverOut(element) {
    if (!element) {
      console.warn('GSAP cardHoverOut: element is null');
      return;
    }

    gsap.to(element, {
      y: 0,
      scale: 1,
      duration: 0.3,
      ease: "power2.out",
      boxShadow: "0 10px 25px rgba(0,0,0,0.05)"
    });
  }

  // Stagger animations for lists
  staggerIn(elements, delay = 0.1) {
    gsap.fromTo(elements,
      { 
        opacity: 0, 
        y: 30,
        scale: 0.9
      },
      { 
        opacity: 1, 
        y: 0,
        scale: 1,
        duration: 0.6,
        ease: "power2.out",
        stagger: delay
      }
    );
  }

  // Counter animation
  countUp(element, from, to, duration = 2) {
    if (!element) {
      console.warn('GSAP countUp: element is null');
      return;
    }

    const obj = { value: from };
    
    gsap.to(obj, {
      value: to,
      duration: duration,
      ease: "power2.out",
      onUpdate: () => {
        if (element) {
          element.textContent = Math.round(obj.value).toLocaleString();
        }
      }
    });
  }

  // Loading animations
  loadingPulse(element) {
    return gsap.to(element, {
      scale: 1.05,
      opacity: 0.7,
      duration: 1,
      ease: "power2.inOut",
      yoyo: true,
      repeat: -1
    });
  }

  // Button interactions
  buttonPress(element) {
    gsap.to(element, {
      scale: 0.95,
      duration: 0.1,
      ease: "power2.out",
      yoyo: true,
      repeat: 1
    });
  }

  // Sidebar animations
  sidebarSlideIn(element) {
    gsap.fromTo(element,
      { 
        x: -280,
        opacity: 0
      },
      { 
        x: 0,
        opacity: 1,
        duration: 0.4,
        ease: "power3.out"
      }
    );
  }

  sidebarSlideOut(element) {
    gsap.to(element, {
      x: -280,
      opacity: 0,
      duration: 0.3,
      ease: "power3.in"
    });
  }

  // Modal animations
  modalFadeIn(backdrop, modal) {
    const tl = gsap.timeline();
    
    tl.fromTo(backdrop, 
      { opacity: 0 },
      { opacity: 1, duration: 0.3, ease: "power2.out" }
    )
    .fromTo(modal,
      { 
        opacity: 0, 
        scale: 0.9,
        y: 20
      },
      { 
        opacity: 1, 
        scale: 1,
        y: 0,
        duration: 0.4,
        ease: "back.out(1.7)"
      },
      "-=0.1"
    );

    return tl;
  }

  modalFadeOut(backdrop, modal) {
    const tl = gsap.timeline();
    
    tl.to(modal, {
      opacity: 0,
      scale: 0.9,
      y: 20,
      duration: 0.3,
      ease: "power2.in"
    })
    .to(backdrop, {
      opacity: 0,
      duration: 0.2,
      ease: "power2.in"
    }, "-=0.1");

    return tl;
  }

  // Stats card reveal
  statsReveal(element) {
    if (!element) {
      console.warn('GSAP statsReveal: element is null');
      return gsap.timeline();
    }

    const icon = element.querySelector('.stat-icon');
    const value = element.querySelector('.stat-value');
    const title = element.querySelector('.stat-title');

    const tl = gsap.timeline();

    tl.fromTo(element,
      { 
        opacity: 0,
        y: 30,
        scale: 0.9
      },
      { 
        opacity: 1,
        y: 0,
        scale: 1,
        duration: 0.5,
        ease: "power2.out"
      }
    );

    if (icon) {
      tl.fromTo(icon,
        { scale: 0, rotation: -180 },
        { scale: 1, rotation: 0, duration: 0.4, ease: "back.out(1.7)" },
        "-=0.3"
      );
    }

    const titleValueElements = [title, value].filter(el => el !== null);
    if (titleValueElements.length > 0) {
      tl.fromTo(titleValueElements,
        { opacity: 0, y: 10 },
        { opacity: 1, y: 0, duration: 0.3, ease: "power2.out", stagger: 0.1 },
        "-=0.2"
      );
    }

    return tl;
  }

  // Notification animations
  notificationSlideIn(element) {
    gsap.fromTo(element,
      { 
        x: 300,
        opacity: 0,
        scale: 0.9
      },
      { 
        x: 0,
        opacity: 1,
        scale: 1,
        duration: 0.5,
        ease: "back.out(1.7)"
      }
    );
  }

  notificationSlideOut(element) {
    gsap.to(element, {
      x: 300,
      opacity: 0,
      scale: 0.9,
      duration: 0.3,
      ease: "power2.in"
    });
  }

  // Form field focus
  fieldFocus(element) {
    gsap.to(element, {
      scale: 1.02,
      duration: 0.2,
      ease: "power2.out"
    });
  }

  fieldBlur(element) {
    gsap.to(element, {
      scale: 1,
      duration: 0.2,
      ease: "power2.out"
    });
  }

  // Kill all animations
  killAll() {
    gsap.killTweensOf("*");
  }

  // Create a master timeline
  createTimeline() {
    return gsap.timeline();
  }
}

export default new AnimationService();
