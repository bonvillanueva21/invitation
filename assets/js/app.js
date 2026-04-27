/* ═══════════════════════════════════════════════
   Franlou's Christening — app.js
   BABY_NAME is injected by index.php via a <script> tag.
   Data files live in: data/invitee.json
                        data/final_god_parent.json
   API endpoint:        save_response.php
═══════════════════════════════════════════════ */

/* ─── State ─── */
let invitees = [];
let currentUser = null;
let gpAccepted = null;

const GUEST_ORDER = ["s-login", "s-welcome", "s-story", "s-venue", "s-gifts", "s-thankyou"];
const GP_ORDER = ["s-login", "s-welcome", "s-story", "s-venue", "s-gifts", "s-godparent", "s-response"];
const GP_DONE_ORDER = ["s-login", "s-welcome", "s-story", "s-venue", "s-gifts", "s-response"];

let order = [];
let idx = 0;

/* ─── Load invitees from data/ folder ─── */
fetch("data/invitee.json")
  .then((r) => r.json())
  .then((d) => {
    invitees = d;
  })
  .catch(() => {});

/* ════════════════════════════════════════
   SLIDE ENGINE
════════════════════════════════════════ */
function buildDots() {
  const el = document.getElementById("dots");
  el.innerHTML = "";
  order.slice(1).forEach((_, i) => {
    const d = document.createElement("div");
    d.className = "dot" + (i + 1 === idx ? " on" : "");
    el.appendChild(d);
  });
}

function goTo(n) {
  document.getElementById(order[idx])?.classList.remove("active");
  idx = Math.max(0, Math.min(n, order.length - 1));
  const slide = document.getElementById(order[idx]);
  slide?.classList.add("active");

  const bg = slide?.querySelector(".slide-bg");
  if (bg) {
    bg.style.transform = "scale(1)";
    requestAnimationFrame(() => (bg.style.transform = ""));
  }

  document.querySelectorAll(".dot").forEach((d, i) => d.classList.toggle("on", i + 1 === idx));

  const isLogin = idx === 0;
  const isGP = order[idx] === "s-godparent";
  const isLast = idx === order.length - 1;

  document.getElementById("nav").classList.toggle("show", !isLogin);
  document.getElementById("btn-prev").disabled = idx <= 1;
  document.getElementById("btn-next").disabled = isLast || isGP;

  const ch = slide?.dataset.chapter || "";
  const lbl = document.getElementById("chapter-label");
  lbl.textContent = ch;
  lbl.classList.toggle("show", !!ch);
}

const nextSlide = () => goTo(idx + 1);
const prevSlide = () => goTo(idx - 1);

/* Keyboard navigation */
document.addEventListener("keydown", (e) => {
  if (e.key === "Enter" && order[idx] === "s-login") handleLogin();
  if (e.key === "ArrowRight" || e.key === "ArrowDown") nextSlide();
  if (e.key === "ArrowLeft" || e.key === "ArrowUp") prevSlide();
});

/* Touch / swipe navigation */
let tx = 0;
document.addEventListener("touchstart", (e) => (tx = e.touches[0].clientX), { passive: true });
document.addEventListener("touchend", (e) => {
  const dx = e.changedTouches[0].clientX - tx;
  if (Math.abs(dx) > 48) dx < 0 ? nextSlide() : prevSlide();
});

/* Code input — digits only */
document.addEventListener("DOMContentLoaded", () => {
  const codeInput = document.getElementById("inp-code");
  if (!codeInput) return;
  codeInput.addEventListener("input", () => {
    codeInput.value = codeInput.value.replace(/\D/g, "").slice(0, 4);
  });
});

/* ════════════════════════════════════════
   LOGIN
   Validates first name + last name + 4-digit code
   against data/invitee.json
════════════════════════════════════════ */
async function handleLogin() {
  const first = document.getElementById("inp-first").value.trim();
  const last = document.getElementById("inp-last").value.trim();
  const code = document.getElementById("inp-code").value.trim();
  const err = document.getElementById("err-msg");
  const btn = document.querySelector(".btn-enter");

  /* ── Field presence + format check ── */
  if (!first || !last || !code) {
    err.style.display = "block";
    err.textContent = "Please enter your first name, last name, and 4-digit code.";
    return;
  }

  if (!/^\d{4}$/.test(code)) {
    err.style.display = "block";
    err.textContent = "The invitation code must be exactly 4 digits.";
    return;
  }

  /* ── Match against guest list ── */
  const found = invitees.find(
    (i) =>
      i.firstName.toLowerCase() === first.toLowerCase() &&
      i.lastName.toLowerCase() === last.toLowerCase() &&
      i.code === code,
  );

  if (!found) {
    err.style.display = "block";

    /* Distinguish between wrong name vs wrong code */
    const nameMatch = invitees.find(
      (i) => i.firstName.toLowerCase() === first.toLowerCase() && i.lastName.toLowerCase() === last.toLowerCase(),
    );

    err.textContent = nameMatch
      ? "Your name was found but the invitation code is incorrect. Please check the code on your invitation."
      : "We couldn't find your name on our guest list. Please double-check your spelling or contact the family.";
    return;
  }

  err.style.display = "none";
  currentUser = found;

  /* ── Personalise slides ── */
  document.getElementById("welcome-heading").innerHTML = `Welcome,<br><span class="em-blue">${found.firstName}.</span>`;

  document.getElementById("welcome-body").textContent =
    found.type === "GUEST"
      ? `We are so happy you're here, ${found.firstName}. You've been chosen to be part of something sacred — a morning of grace, love, and new beginnings.`
      : `Your presence means the world to us, ${found.firstName}. We have something heartfelt to share with you as we walk through this special day together.`;

  document.getElementById("thankyou-name").textContent = `${found.firstName}.`;

  /* ── Route: GUEST vs GOD_PARENT ── */
  if (found.type === "GOD_PARENT") {
    btn.textContent = "Checking…";
    btn.disabled = true;

    try {
      const res = await fetch(
        `save_response.php?action=check&firstName=${encodeURIComponent(found.firstName)}&lastName=${encodeURIComponent(found.lastName)}`,
      );
      const data = await res.json();

      if (data.found) {
        gpAccepted = data.entry.accepted;
        populateResponse(data.entry.accepted, found.firstName, true);
        order = [...GP_DONE_ORDER];
      } else {
        order = [...GP_ORDER];
      }
    } catch {
      order = [...GP_ORDER];
    }

    btn.textContent = "Enter";
    btn.disabled = false;
  } else {
    order = [...GUEST_ORDER];
  }

  buildDots();
  goTo(1);
}

/* ════════════════════════════════════════
   POPULATE GODPARENT RESPONSE SLIDE
════════════════════════════════════════ */
function populateResponse(accepted, firstName, alreadyAnswered = false) {
  gpAccepted = accepted;

  document.getElementById("resp-seal").textContent = accepted ? "✦" : "♡";
  document.getElementById("resp-heading").textContent = accepted
    ? `Thank you, ${firstName}!`
    : `We understand, ${firstName}.`;

  document.getElementById("resp-body").innerHTML = accepted
    ? `Your gracious <em>yes</em> fills our hearts with immeasurable joy. <em>${BABY_NAME}</em> is truly blessed to have you walk beside him in faith.`
    : `Thank you for your honesty and love. We hope to still celebrate this beautiful day with you. <em>${BABY_NAME}</em> cherishes your presence.`;

  document.getElementById("resp-seeyou").textContent = accepted
    ? "See you at the altar. ✦"
    : "We hope to still see you on the day. ♡";

  const alreadyEl = document.getElementById("resp-already");
  const eyebrowEl = document.getElementById("resp-eyebrow");
  if (alreadyAnswered) {
    alreadyEl.style.display = "block";
    eyebrowEl.textContent = "Already Responded";
  } else {
    alreadyEl.style.display = "none";
    eyebrowEl.textContent = "Response Recorded";
  }

  document.getElementById("btn-print-resp").style.display = "inline-flex";
}

/* ════════════════════════════════════════
   GODPARENT YES / DECLINE
════════════════════════════════════════ */
async function handleGP(accepted) {
  if (!currentUser) return;
  document.querySelectorAll(".btn-gp").forEach((b) => (b.disabled = true));

  try {
    await fetch("save_response.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        firstName: currentUser.firstName,
        lastName: currentUser.lastName,
        accepted,
      }),
    });
  } catch {
    /* silent fail — still show response slide */
  }

  populateResponse(accepted, currentUser.firstName, false);
  goTo(idx + 1);
  document.querySelectorAll(".btn-gp").forEach((b) => (b.disabled = false));
}

/* ════════════════════════════════════════
   PRINT INVITATION (PDF)
════════════════════════════════════════ */
async function downloadInvitation() {
  if (!currentUser) return;

  document.getElementById("pi-guest-name").textContent = `${currentUser.firstName} ${currentUser.lastName}`;
  document.getElementById("pi-eyebrow-label").textContent = "You are warmly invited";
  document.getElementById("pi-role-badge").style.display = "none";

  const invitationElement = document.getElementById("print-invitation");
  const clone = invitationElement.cloneNode(true);
  clone.style.position = "absolute";
  clone.style.left = "-9999px";
  clone.style.display = "block";
  document.body.appendChild(clone);

  html2canvas(clone, { scale: 2, useCORS: true })
    .then((canvas) => {
      const imgData = canvas.toDataURL("image/png");
      const { jsPDF } = window.jspdf;
      const pdf = new jsPDF({
        orientation: "portrait",
        unit: "px",
        format: [canvas.width, canvas.height],
      });
      pdf.addImage(imgData, "PNG", 0, 0, canvas.width, canvas.height);
      pdf.save(`${currentUser.firstName}_${currentUser.lastName}_Invitation.pdf`);
    })
    .finally(() => {
      clone.remove();
    });
}
