(function() {
        "use strict";

        const baseData = window.ELEUIT_DATA || {};
        const live = window.ELEUIT_LIVE_DATA || {};
        const data = {
            services: baseData.services || {},
            roles: baseData.roles || {},
            dashboard: Object.assign({}, baseData.dashboard || {}),
            compartments: Array.isArray(live.compartments) && live.compartments.length > 0 ?
                live.compartments : baseData.compartments || [],
        };
        if (live.dashboardAll) {
            data.dashboard.all = Object.assign({}, data.dashboard.all, live.dashboardAll);
        }

        const htmlEl = document.documentElement;
        const state = {
            theme: "dark",
            filter: "all",
            dashMode: "ready",
            selectedBlockId: data.compartments[0] ? data.compartments[0].id : "A",
            activeRole: "petani",
            activeRail: "overview",
            lastFocusedTrigger: null,
        };

        const getEl = (id) => document.getElementById(id);

        function applyTheme(theme) {
            state.theme = theme === "light" ? "light" : "dark";
            htmlEl.setAttribute("data-theme", state.theme);
            const toggleBtn = getEl("theme-toggle");
            const sunIcon = getEl("icon-sun");
            const moonIcon = getEl("icon-moon");
            const mobileToggleBtn = getEl("mobile-theme-toggle");

            if (toggleBtn) {
                const isLight = state.theme === "light";
                toggleBtn.setAttribute("aria-pressed", String(isLight));
                toggleBtn.setAttribute(
                    "aria-label",
                    isLight ? "Ganti ke mode gelap" : "Ganti ke mode terang"
                );
            }
            if (mobileToggleBtn) {
                mobileToggleBtn.textContent =
                    state.theme === "light" ? "Aktifkan Mode Gelap" : "Aktifkan Mode Terang";
            }
            if (sunIcon && moonIcon) {
                sunIcon.hidden = state.theme === "light";
                moonIcon.hidden = state.theme !== "light";
            }
            try {
                localStorage.setItem("eleuit-theme", state.theme);
            } catch (_) {}
        }

        function initTheme() {
            let saved = "dark";
            try {
                const stored = localStorage.getItem("eleuit-theme");
                if (stored === "light" || stored === "dark") saved = stored;
            } catch (_) {}
            applyTheme(saved);

            const toggle = getEl("theme-toggle");
            if (toggle) {
                toggle.addEventListener("click", () => {
                    applyTheme(state.theme === "dark" ? "light" : "dark");
                });
            }
            const mobileToggle = getEl("mobile-theme-toggle");
            if (mobileToggle) {
                mobileToggle.addEventListener("click", () => {
                    applyTheme(state.theme === "dark" ? "light" : "dark");
                });
            }
        }

        function initHeaderAndScrollSpy() {
            const header = getEl("site-header");
            const navLinks = Array.from(
                document.querySelectorAll(".nav-link, .mobile-drawer-link")
            );
            const sectionIds = ["beranda", "layanan", "sistem", "panduan", "tentang", "kontak"];
            const sections = sectionIds.map((id) => getEl(id)).filter(Boolean);

            function setActiveLink(id) {
                navLinks.forEach((link) => {
                    const active = link.getAttribute("href") === `#${id}`;
                    link.classList.toggle("is-active", active);
                    if (active) link.setAttribute("aria-current", "true");
                    else link.removeAttribute("aria-current");
                });
            }

            function updateHeaderAndActive() {
                if (header) header.classList.toggle("is-scrolled", window.scrollY > 36);
                const nearBottom =
                    window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 40;
                if (nearBottom) {
                    setActiveLink("kontak");
                    return;
                }
                const probeY = 148;
                let currentId = sectionIds[0];
                for (const sec of sections) {
                    if (sec.getBoundingClientRect().top <= probeY) currentId = sec.id;
                }
                setActiveLink(currentId);
            }

            updateHeaderAndActive();
            window.addEventListener("scroll", updateHeaderAndActive, { passive: true });
            window.addEventListener("resize", updateHeaderAndActive, { passive: true });
            navLinks.forEach((link) => {
                link.addEventListener("click", () => {
                    const href = link.getAttribute("href");
                    if (href && href.startsWith("#")) setActiveLink(href.slice(1));
                });
            });
        }

        function initMobileDrawer() {
            const openBtn = getEl("mobile-menu-open");
            const closeBtn = getEl("mobile-menu-close");
            const drawer = getEl("mobile-drawer");
            if (!openBtn || !closeBtn || !drawer) return;

            function openDrawer() {
                drawer.classList.add("is-open");
                drawer.setAttribute("aria-hidden", "false");
                openBtn.setAttribute("aria-expanded", "true");
                closeBtn.focus();
            }

            function closeDrawer() {
                drawer.classList.remove("is-open");
                drawer.setAttribute("aria-hidden", "true");
                openBtn.setAttribute("aria-expanded", "false");
                openBtn.focus();
            }

            openBtn.addEventListener("click", openDrawer);
            closeBtn.addEventListener("click", closeDrawer);
            drawer.addEventListener("click", (e) => {
                if (e.target === drawer) closeDrawer();
            });
            drawer.querySelectorAll("a[href]").forEach((link) => {
                link.addEventListener("click", () => {
                    drawer.classList.remove("is-open");
                    drawer.setAttribute("aria-hidden", "true");
                    openBtn.setAttribute("aria-expanded", "false");
                });
            });
            document.addEventListener("keydown", (e) => {
                if (e.key === "Escape" && drawer.classList.contains("is-open")) closeDrawer();
            });
        }

        function renderLineChart(values, months) {
            const svg = getEl("dash-trend-svg");
            if (!svg || !values || !values.length) return;
            const width = 260,
                height = 92,
                padX = 12,
                padTop = 10,
                padBottom = 22;
            const maxVal = Math.max(...values, 1) * 1.15;
            const stepX = (width - padX * 2) / Math.max(values.length - 1, 1);

            const pts = values.map((v, i) => ({
                x: padX + i * stepX,
                y: height - padBottom - (v / maxVal) * (height - padTop - padBottom),
                m: months[i] || "",
            }));

            const linePath = pts
                .map((p, i) => `${i === 0 ? "M" : "L"}${p.x.toFixed(1)},${p.y.toFixed(1)}`)
                .join(" ");
            const areaPath = `${linePath} L${pts[pts.length - 1].x.toFixed(1)},${(
      height - padBottom
    ).toFixed(1)} L${pts[0].x.toFixed(1)},${(height - padBottom).toFixed(1)} Z`;

            svg.innerHTML = `
      <defs>
        <linearGradient id="trendGrad" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" stop-color="var(--accent-line)" stop-opacity="0.34" />
          <stop offset="100%" stop-color="var(--accent-line)" stop-opacity="0.02" />
        </linearGradient>
      </defs>
      <line x1="${padX}" y1="${height - padBottom}" x2="${width - padX}" y2="${height - padBottom}" stroke="var(--border-subtle)" stroke-width="1" />
      <path d="${areaPath}" fill="url(#trendGrad)" />
      <path d="${linePath}" fill="none" stroke="var(--accent)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
      ${pts.map((p) => `<circle cx="${p.x.toFixed(1)}" cy="${p.y.toFixed(1)}" r="${p === pts[pts.length - 1] ? "3.8" : "2.4"}" fill="var(--accent)" />`).join("")}
      ${pts.map((p) => `<text x="${p.x.toFixed(1)}" y="${height - 5}" text-anchor="middle" font-size="9" fill="var(--text-muted)">${p.m}</text>`).join("")}
    `;
  }

  function renderDonut(pct) {
    const ring = getEl("dash-donut-ring");
    const label = getEl("dash-donut-pct");
    if (!ring || !label) return;
    const radius = 38;
    const circumference = 2 * Math.PI * radius;
    const clamped = Math.max(0, Math.min(100, Number(pct) || 0));
    ring.setAttribute("stroke-dasharray", `${circumference.toFixed(2)} ${circumference.toFixed(2)}`);
    ring.setAttribute("stroke-dashoffset", (circumference * (1 - clamped / 100)).toFixed(2));
    label.textContent = `${clamped}%`;
  }

  function getFilteredCompartments() {
    if (state.filter === "all") return data.compartments;
    const filtered = data.compartments.filter((b) => b.type === state.filter);
    return filtered.length ? filtered : data.compartments;
  }

  function escapeHtml(str) {
    return String(str ?? "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;");
  }

  function renderCompartments() {
    const grid = getEl("dash-blocks-grid");
    const detail = getEl("dash-block-detail");
    if (!grid || !detail) return;

    const visibleBlocks = getFilteredCompartments();
    if (!visibleBlocks.some((b) => b.id === state.selectedBlockId)) {
      state.selectedBlockId = visibleBlocks[0] ? visibleBlocks[0].id : "A";
    }

    grid.innerHTML = visibleBlocks
      .map((block) => {
        const selected = block.id === state.selectedBlockId;
        const barColor =
          block.statusClass === "status-warn"
            ? "var(--status-warn)"
            : block.statusClass === "status-critical"
            ? "var(--status-critical)"
            : "var(--accent)";
        return `
          <button type="button" class="block-btn ${selected ? "is-selected" : ""}" data-block-id="${escapeHtml(block.id)}" aria-pressed="${selected}">
            <span class="block-code">${escapeHtml(block.name)}</span>
            <span class="block-commodity">${escapeHtml(block.commodity)}</span>
            <span class="block-fill-track" aria-hidden="true">
              <span class="block-fill-bar" style="width:${Number(block.fillPct) || 0}%;background-color:${barColor}"></span>
            </span>
            <span class="status-chip ${escapeHtml(block.statusClass)}">${escapeHtml(block.moisture)} · ${escapeHtml(block.status)}</span>
          </button>
        `;
      })
      .join("");

    grid.querySelectorAll(".block-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        state.selectedBlockId = btn.getAttribute("data-block-id");
        renderCompartments();
      });
    });

    const active = visibleBlocks.find((b) => b.id === state.selectedBlockId) || visibleBlocks[0];
    if (active) {
      detail.innerHTML = `
        <span><strong>${escapeHtml(active.name)} (${escapeHtml(active.commodity)}):</strong> Terisi <strong class="mono-num">${escapeHtml(active.weight)} (${Number(active.fillPct) || 0}%)</strong></span>
        <span>Parameter <strong class="mono-num">${escapeHtml(active.moisture)}</strong></span>
        <span>Status: <strong>${escapeHtml(active.inspected)}</strong></span>
        <span>${escapeHtml(active.note)}</span>
      `;
    }
  }

  function applyRailHighlight() {
    const panes = {
      overview: null,
      blocks: "pane-blocks",
      activity: "pane-activity",
      room: "pane-room",
    };
    document.querySelectorAll(".dash-pane.is-highlighted").forEach((el) => {
      el.classList.remove("is-highlighted");
    });
    document.querySelectorAll(".dash-rail-btn").forEach((btn) => {
      const isActive = btn.getAttribute("data-rail") === state.activeRail;
      btn.classList.toggle("is-active", isActive);
      btn.setAttribute("aria-pressed", String(isActive));
    });
    const targetId = panes[state.activeRail];
    if (targetId && getEl(targetId)) getEl(targetId).classList.add("is-highlighted");
  }

  function renderDashboard() {
    const readyEl = getEl("dash-content-ready");
    const loadingEl = getEl("dash-state-loading");
    const emptyEl = getEl("dash-state-empty");
    const errorEl = getEl("dash-state-error");
    if (!readyEl || !loadingEl || !emptyEl || !errorEl) return;

    readyEl.hidden = state.dashMode !== "ready";
    loadingEl.hidden = state.dashMode !== "loading";
    emptyEl.hidden = state.dashMode !== "empty";
    errorEl.hidden = state.dashMode !== "error";

    document.querySelectorAll(".tab-btn[data-filter]").forEach((btn) => {
      const active = btn.getAttribute("data-filter") === state.filter;
      btn.classList.toggle("is-active", active);
      btn.setAttribute("aria-selected", String(active));
    });
    document.querySelectorAll(".state-btn[data-dash-state]").forEach((btn) => {
      const active = btn.getAttribute("data-dash-state") === state.dashMode;
      btn.classList.toggle("is-active", active);
      btn.setAttribute("aria-pressed", String(active));
    });

    if (state.dashMode !== "ready") return;
    const view = data.dashboard[state.filter] || data.dashboard.all;
    if (!view) return;

    getEl("dash-members").textContent = view.members;
    getEl("dash-members-sub").textContent = view.membersSub;
    getEl("dash-stock").textContent = view.stock;
    getEl("dash-stock-sub").textContent = view.stockSub;
    getEl("dash-delta").textContent = view.delta;
    getEl("dash-donut-note").textContent = view.capacityNote;
    getEl("dash-room-temp").textContent = view.temp;
    getEl("dash-room-humidity").textContent = view.humidity;
    getEl("dash-room-airflow").textContent = view.airflow;
    getEl("dash-room-check").textContent = view.lastCheck;

    const statusBadge = getEl("dash-room-status");
    statusBadge.textContent = view.roomStatus;
    statusBadge.className = `status-chip ${view.roomStatusClass}`;

    getEl("dash-activity-list").innerHTML = (view.activities || [])
      .map(
        (item) => `
          <li class="activity-item">
            <span class="activity-title">${escapeHtml(item.title)}</span>
            <span class="activity-meta">${escapeHtml(item.meta)}</span>
          </li>
        `
      )
      .join("");

    renderLineChart(view.trend, view.months);
    renderDonut(view.capacityPct);
    renderCompartments();
    applyRailHighlight();
  }

  function initDashboard() {
    document.querySelectorAll(".tab-btn[data-filter]").forEach((btn) => {
      btn.addEventListener("click", () => {
        state.filter = btn.getAttribute("data-filter");
        state.dashMode = "ready";
        renderDashboard();
      });
    });
    document.querySelectorAll(".state-btn[data-dash-state]").forEach((btn) => {
      btn.addEventListener("click", () => {
        state.dashMode = btn.getAttribute("data-dash-state");
        renderDashboard();
      });
    });
    document.querySelectorAll(".dash-rail-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        state.activeRail = btn.getAttribute("data-rail");
        state.dashMode = "ready";
        renderDashboard();
      });
    });
    const resetBtn = getEl("dash-reset-empty");
    if (resetBtn) {
      resetBtn.addEventListener("click", () => {
        state.filter = "all";
        state.dashMode = "ready";
        renderDashboard();
      });
    }
    const retryBtn = getEl("dash-retry-error");
    if (retryBtn) {
      retryBtn.addEventListener("click", () => {
        state.dashMode = "loading";
        renderDashboard();
        window.setTimeout(() => {
          state.dashMode = "ready";
          renderDashboard();
        }, 550);
      });
    }
    renderDashboard();
  }

  function renderRolePanel() {
    const role = data.roles[state.activeRole];
    if (!role) return;
    document.querySelectorAll(".role-tab-btn").forEach((btn) => {
      const active = btn.getAttribute("data-role") === state.activeRole;
      btn.classList.toggle("is-active", active);
      btn.setAttribute("aria-selected", String(active));
    });
    getEl("role-title").textContent = role.title;
    getEl("role-summary").textContent = role.summary;
    getEl("role-perms").innerHTML = role.perms
      .map(([k, v]) => `<li><span>${escapeHtml(k)}</span><strong>${escapeHtml(v)}</strong></li>`)
      .join("");
    getEl("role-steps").innerHTML = role.steps
      .map(
        (s) => `
          <li class="workflow-item">
            <span class="workflow-num mono-num">${escapeHtml(s.num)}</span>
            <div>
              <h4>${escapeHtml(s.title)}</h4>
              <p>${escapeHtml(s.text)}</p>
            </div>
          </li>
        `
      )
      .join("");
  }

  function initRoleTabs() {
    document.querySelectorAll(".role-tab-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        state.activeRole = btn.getAttribute("data-role");
        renderRolePanel();
      });
    });
    renderRolePanel();
  }

  function openModal(backdropId, triggerEl) {
    const backdrop = getEl(backdropId);
    if (!backdrop) return;
    state.lastFocusedTrigger = triggerEl || document.activeElement;
    backdrop.classList.add("is-open");
    backdrop.setAttribute("aria-hidden", "false");
    const closeBtn = backdrop.querySelector("[data-close-modal]");
    if (closeBtn) closeBtn.focus();
  }

  function closeModal(backdrop, restoreFocus = true) {
    if (!backdrop) return;
    backdrop.classList.remove("is-open");
    backdrop.setAttribute("aria-hidden", "true");
    if (
      restoreFocus &&
      state.lastFocusedTrigger &&
      typeof state.lastFocusedTrigger.focus === "function"
    ) {
      state.lastFocusedTrigger.focus();
    }
  }

  function initModals() {
    document.querySelectorAll("[data-close-modal]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const isAnchorNav =
          btn.tagName === "A" && btn.getAttribute("href")?.startsWith("#");
        closeModal(btn.closest(".modal-backdrop"), !isAnchorNav);
      });
    });
    document.querySelectorAll(".modal-backdrop").forEach((backdrop) => {
      backdrop.addEventListener("click", (e) => {
        if (e.target === backdrop) closeModal(backdrop);
      });
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        document.querySelectorAll(".modal-backdrop.is-open").forEach((b) => closeModal(b));
      }
    });

    document.querySelectorAll("[data-service-key]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const svc = data.services[btn.getAttribute("data-service-key")];
        if (!svc) return;
        getEl("service-modal-cat").textContent = svc.category;
        getEl("service-modal-title").textContent = svc.title;
        getEl("service-modal-summary").textContent = svc.summary;
        getEl("service-modal-note").textContent = svc.note;
        getEl("service-modal-fields").innerHTML = svc.fields
          .map(([k, v]) => `<li><span>${escapeHtml(k)}</span><strong>${escapeHtml(v)}</strong></li>`)
          .join("");
        openModal("service-modal", btn);
      });
    });

    document.querySelectorAll("[data-open-auth]").forEach((btn) => {
      btn.addEventListener("click", () => {
        setAuthMode(btn.getAttribute("data-open-auth") || "login");
        openModal("auth-modal", btn);
      });
    });

    const authForm = getEl("auth-form");
    const authError = getEl("auth-error");
    const authSuccess = getEl("auth-success");
    const tabLogin = getEl("auth-tab-login");
    const tabRegister = getEl("auth-tab-register");
    const loginFields = getEl("auth-login-fields");
    const registerFields = getEl("auth-register-fields");
    const submitBtn = getEl("auth-submit-btn");

    let currentAuthMode = "login";

    function setAuthMode(mode) {
      currentAuthMode = mode === "register" ? "register" : "login";
      const isReg = currentAuthMode === "register";
      if (tabLogin && tabRegister) {
        tabLogin.classList.toggle("is-active", !isReg);
        tabLogin.setAttribute("aria-selected", String(!isReg));
        tabRegister.classList.toggle("is-active", isReg);
        tabRegister.setAttribute("aria-selected", String(isReg));
      }
      if (loginFields) loginFields.hidden = isReg;
      if (registerFields) registerFields.hidden = !isReg;
      if (submitBtn) submitBtn.textContent = isReg ? "Kirim Permintaan Daftar" : "Masuk ke Sistem";
      if (authError) authError.hidden = true;
      if (authSuccess) authSuccess.hidden = true;
    }

    if (tabLogin && tabRegister) {
      tabLogin.addEventListener("click", () => setAuthMode("login"));
      tabRegister.addEventListener("click", () => setAuthMode("register"));
    }

    if (authForm) {
      authForm.addEventListener("submit", (e) => {
        if (currentAuthMode === "login") {
          const email = (getEl("auth-email")?.value || "").trim();
          const pwd = getEl("auth-password")?.value || "";
          if (!email || !pwd) {
            e.preventDefault();
            authError.textContent = "Email dan kata sandi wajib diisi.";
            authError.hidden = false;
          }
          return;
        }

        e.preventDefault();
        authError.hidden = true;
        authSuccess.hidden = true;
        const name = (getEl("auth-name")?.value || "").trim();
        const dusun = (getEl("auth-dusun")?.value || "").trim();
        if (name.length < 3 || dusun.length < 2) {
          authError.textContent = "Isi nama lengkap (min. 3 karakter) dan dusun/kelompok tani.";
          authError.hidden = false;
          return;
        }
        authSuccess.textContent = `Pengajuan akun untuk ${name} (${dusun}) hanya berupa pratinjau. Pendaftaran anggota baru dilakukan oleh Admin Desa.`;
        authSuccess.hidden = false;
      });
    }

    if (window.ELEUIT_AUTO_OPEN_LOGIN) {
      setAuthMode("login");
      openModal("auth-modal", null);
      if (authError && window.ELEUIT_LOGIN_ERROR) {
        authError.textContent = window.ELEUIT_LOGIN_ERROR;
        authError.hidden = false;
      }
    }
  }

  function initReveal() {
    const items = document.querySelectorAll(".reveal");
    if (!items.length) return;
    if (
      window.matchMedia("(prefers-reduced-motion: reduce)").matches ||
      !("IntersectionObserver" in window)
    ) {
      items.forEach((el) => el.classList.add("is-visible"));
      return;
    }
    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12 }
    );
    items.forEach((el) => observer.observe(el));
  }

  document.addEventListener("DOMContentLoaded", () => {
    initTheme();
    initHeaderAndScrollSpy();
    initMobileDrawer();
    initDashboard();
    initRoleTabs();
    initModals();
    initReveal();
  });
})();