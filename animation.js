document.addEventListener("DOMContentLoaded", () => {
  //   // Animation octogone
  //   const octagon = document.querySelector("svg");
  //   if (octagon) {
  //     let rotation = 0;
  //     function rotateOctagon() {
  //       rotation += 0.2;
  //       octagon.style.transform = `rotate(${rotation}deg)`;
  //       requestAnimationFrame(rotateOctagon);
  //     }
  //     rotateOctagon();
  //   }

  // Configuration de l'Intersection Observer pour les descriptions
  const observerOptions = {
    root: null,
    rootMargin: "0px",
    threshold: 0.2,
  };

  const observerCallback = (entries, observer) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("visible");
      } else {
        entry.target.classList.remove("visible");
      }
    });
  };

  const observer = new IntersectionObserver(observerCallback, observerOptions);
  const descriptionsSection = document.querySelector(".descriptions-section");
  if (descriptionsSection) {
    observer.observe(descriptionsSection);
  }

  // Observer pour les crédits - ANIMATION À CHAQUE SCROLL
  const creditItems = document.querySelectorAll(".credit-item");
  if (creditItems.length > 0) {
    const creditObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("visible");
          }
        });
      },
      {
        threshold: 0.2, // Se déclenche quand 20% est visible
        rootMargin: "0px 0px -100px 0px", // Déclenche un peu avant
      }
    );

    creditItems.forEach((item) => {
      creditObserver.observe(item);
    });
  }

  // Animation hover pour les images de crédits
  creditItems.forEach((item) => {
    const img = item.querySelector(".credit-image img");
    if (img) {
      item.addEventListener("mouseenter", () => {
        img.style.transform = "scale(1.1)";
      });
      item.addEventListener("mouseleave", () => {
        img.style.transform = "scale(1)";
      });
    }
  });

  document.addEventListener("scroll", function () {
    const tim = document.querySelector("#tim");
    const ensemble = document.querySelector("#ensemble");
    const piedDePage = document.querySelector("footer");

    if (tim && ensemble && piedDePage) {
      const positionDefilement = window.scrollY + window.innerHeight;
      const hauteurPage = document.body.scrollHeight;

      const distanceDuBas = hauteurPage - positionDefilement;

      const pointArret = piedDePage.offsetHeight / 2;

      let distanceAjustee = distanceDuBas - pointArret;

      if (distanceAjustee < 0) distanceAjustee = 0;

      const zoneAnimation = 400;

      let progression = 1 - distanceAjustee / zoneAnimation;

      if (progression < 0) progression = 0;
      if (progression > 1) progression = 1;

      const ecartementMax = 150;
      const decalageActuel = (1 - progression) * ecartementMax;
      const estGrandEcran = window.innerWidth >= 768;

      if (estGrandEcran) {
        tim.style.transform = `translate(-100%, -100%) translateX(-${decalageActuel}px)`;
        ensemble.style.transform = `translateX(0%) translateX(${decalageActuel}px)`;
      } else {
        tim.style.transform = `translate(-50%, -100%) translateX(-${decalageActuel}px)`;
        ensemble.style.transform = `translateX(-50%) translateX(${decalageActuel}px)`;
      }

      tim.style.opacity = progression;
      ensemble.style.opacity = progression;
    }
  });

  let dernierePositionScroll = 0;
  const entete = document.querySelector("header");
  const seuilDefilement = 5;

  window.addEventListener("scroll", function () {
    let positionActuelle = window.scrollY || document.documentElement.scrollTop;

    if (positionActuelle < 0) {
      positionActuelle = 0;
    }

    if (
      positionActuelle > dernierePositionScroll &&
      positionActuelle > seuilDefilement
    ) {
      entete.classList.add("header-cacher");
      document.body.classList.remove("ouvert");
    } else {
      entete.classList.remove("header-cacher");
    }

    dernierePositionScroll = positionActuelle;
  });
});
