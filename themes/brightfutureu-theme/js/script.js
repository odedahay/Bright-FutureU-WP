const menuToggle = document.querySelector(".menu-toggle");
const navLinks = document.querySelector(".nav-links");
const mainNav = document.querySelector(".main-nav");
const mobileNavQuery = window.matchMedia("(max-width: 1100px)");

const announcementTrigger = document.querySelector('.announcement-image[aria-controls="announcement-image-dialog"]');
const announcementDialog = document.querySelector("#announcement-image-dialog");

if (announcementTrigger && typeof announcementDialog?.showModal === "function") {
  announcementTrigger.addEventListener("click", (event) => {
    event.preventDefault();
    announcementDialog.showModal();
    document.body.classList.add("announcement-dialog-open");
  });

  announcementDialog.querySelector(".announcement-dialog-close")?.addEventListener("click", () => {
    announcementDialog.close();
  });

  announcementDialog.addEventListener("click", (event) => {
    const bounds = announcementDialog.getBoundingClientRect();
    if (event.target === announcementDialog &&
        (event.clientX < bounds.left || event.clientX > bounds.right ||
         event.clientY < bounds.top || event.clientY > bounds.bottom)) {
      announcementDialog.close();
    }
  });

  announcementDialog.addEventListener("close", () => {
    document.body.classList.remove("announcement-dialog-open");
    announcementTrigger.focus();
  });
}

document.addEventListener("wpcf7mailsent", (event) => {
  const redirectUrl = event.target.closest("[data-success-redirect]")?.dataset.successRedirect;
  if (redirectUrl) {
    window.location.assign(redirectUrl);
  }
});

document.querySelectorAll("[data-current-year]").forEach((year) => {
  year.textContent = new Date().getFullYear();
});

const updateNavScrollState = () => {
  mainNav?.classList.toggle("is-scrolled", window.scrollY > 8);
};

updateNavScrollState();
window.addEventListener("scroll", updateNavScrollState, { passive: true });

menuToggle?.addEventListener("click", () => {
  const isOpen = navLinks.classList.toggle("is-open");
  menuToggle.setAttribute("aria-expanded", String(isOpen));
  if (!isOpen) {
    navLinks.querySelectorAll(".nav-dropdown.is-open").forEach((dropdown) => {
      dropdown.classList.remove("is-open");
      dropdown.querySelector(".nav-dropdown-trigger")?.setAttribute("aria-expanded", "false");
    });
  }
});

navLinks?.addEventListener("click", (event) => {
  const dropdownTrigger = event.target.closest(".nav-dropdown-trigger");
  if (dropdownTrigger && mobileNavQuery.matches) {
    event.preventDefault();
    const dropdown = dropdownTrigger.closest(".nav-dropdown");
    const isOpen = dropdown.classList.toggle("is-open");
    dropdownTrigger.setAttribute("aria-expanded", String(isOpen));
    return;
  }

  if (event.target.closest(".nav-dropdown-menu a")) {
    event.target.closest(".nav-dropdown")?.classList.remove("is-open");
  }

  if (event.target.closest("a")) {
    navLinks.classList.remove("is-open");
    menuToggle?.setAttribute("aria-expanded", "false");
    navLinks.querySelectorAll(".nav-dropdown.is-open").forEach((dropdown) => {
      dropdown.classList.remove("is-open");
      dropdown.querySelector(".nav-dropdown-trigger")?.setAttribute("aria-expanded", "false");
    });
  }
});

document.querySelectorAll(".accordion button").forEach((button) => {
  button.addEventListener("click", () => {
    document.querySelectorAll(".accordion button").forEach((item) => {
      if (item !== button) item.classList.remove("is-open");
    });
    button.classList.toggle("is-open");
  });
});

const eventFilterButtons = document.querySelectorAll("[data-event-filter]");
const eventSearch = document.querySelector("[data-event-search]");
const eventCards = document.querySelectorAll("[data-event-card]");
const eventsEmpty = document.querySelector("[data-events-empty]");
let activeEventFilter = "all";

const updateEventCards = () => {
  const searchTerm = eventSearch?.value.trim().toLowerCase() || "";
  let visibleCount = 0;

  eventCards.forEach((card) => {
    const matchesFilter = activeEventFilter === "all" || card.dataset.category === activeEventFilter;
    const matchesSearch = !searchTerm || (card.textContent || "").toLowerCase().includes(searchTerm);
    const isVisible = matchesFilter && matchesSearch;

    card.hidden = !isVisible;
    if (isVisible) visibleCount += 1;
  });

  if (eventsEmpty) {
    eventsEmpty.hidden = visibleCount > 0;
  }
};

eventFilterButtons.forEach((button) => {
  button.addEventListener("click", () => {
    activeEventFilter = button.dataset.eventFilter || "all";
    eventFilterButtons.forEach((item) => {
      item.classList.toggle("is-active", item === button);
    });
    updateEventCards();
  });
});

eventSearch?.addEventListener("input", updateEventCards);

const videoModal = document.querySelector("#video-modal");
const videoFrame = videoModal?.querySelector("[data-video-frame]");
const videoCloseButtons = videoModal?.querySelectorAll("[data-video-close]");
let activeVideoTrigger = null;

const closeVideoModal = () => {
  if (!videoModal || !videoFrame) return;

  videoModal.classList.remove("is-open");
  videoModal.setAttribute("aria-hidden", "true");
  document.body.classList.remove("video-modal-open");
  videoFrame.replaceChildren();
  activeVideoTrigger?.focus();
  activeVideoTrigger = null;
};

document.querySelectorAll(".video-play").forEach((button) => {
  button.addEventListener("click", () => {
    if (!videoModal || !videoFrame) return;

    activeVideoTrigger = button;
    const videoUrl = button.dataset.videoUrl;
    const iframe = document.createElement("iframe");
    iframe.src = `${videoUrl}${videoUrl.includes("?") ? "&" : "?"}autoplay=1`;
    iframe.title = "Bright Future U virtual tour video";
    iframe.allow = "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share";
    iframe.referrerPolicy = "strict-origin-when-cross-origin";
    iframe.allowFullscreen = true;

    videoFrame.replaceChildren(iframe);
    videoModal.classList.add("is-open");
    videoModal.setAttribute("aria-hidden", "false");
    document.body.classList.add("video-modal-open");
    videoModal.querySelector(".video-modal-close")?.focus();
  });
});

videoCloseButtons?.forEach((button) => {
  button.addEventListener("click", closeVideoModal);
});

document.addEventListener("keydown", (event) => {
  if (event.key === "Escape" && videoModal?.classList.contains("is-open")) {
    closeVideoModal();
  }
});
