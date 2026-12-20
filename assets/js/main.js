function handleSmartBack(btnEl) {
    const fallback = btnEl && btnEl.dataset.fallback ? btnEl.dataset.fallback : "index.php";
    if (window.history.length > 1 && document.referrer && document.referrer.indexOf(window.location.origin) === 0) {
        window.history.back();
    } else {
        window.location.href = fallback;
    }
}

(function () {
    const preloader = document.getElementById("qp-preloader");
    if (preloader) {
        let dismissed = false;

        function hidePreloader() {
            if (dismissed) return;
            dismissed = true;
            preloader.classList.add("qp-preloader-hide");
            setTimeout(function () {
                if (preloader && preloader.parentNode) {
                    preloader.style.display = "none";
                }
            }, 500);
        }

        window.addEventListener("load", function () {
            setTimeout(hidePreloader, 2500);
        });

        setTimeout(hidePreloader, 4500);
    }

    const quizForm = document.getElementById("quiz-attempt-form");
    const timerEl = document.getElementById("quiz-timer");
    const recoveryNotice = document.getElementById("draft-restored-notice");

    if (!quizForm) {
        return;
    }

    const quizKey = quizForm.dataset.quizKey || "quizpoint_default_draft";
    const initialSeconds = parseInt(quizForm.dataset.durationSeconds || "300", 10);
    let remainingSeconds = Number.isFinite(initialSeconds) && initialSeconds > 0 ? initialSeconds : 300;
    let isSubmitting = false;

    function loadSavedDraft() {
        try {
            const raw = localStorage.getItem(quizKey);
            if (!raw) return null;
            return JSON.parse(raw);
        } catch (err) {
            return null;
        }
    }

    function saveDraftState() {
        if (isSubmitting) return;
        const selectedAnswers = {};
        const inputs = quizForm.querySelectorAll('input[type="radio"]:checked');
        inputs.forEach((input) => {
            selectedAnswers[input.name] = input.value;
        });

        try {
            localStorage.setItem(
                quizKey,
                JSON.stringify({
                    answers: selectedAnswers,
                    remainingSeconds: remainingSeconds
                })
            );
        } catch (err) {
            // Safe storage fallback
        }
    }

    function clearDraftState() {
        try {
            localStorage.removeItem(quizKey);
        } catch (err) {
            // Safe storage fallback
        }
    }

    function formatTime(sec) {
        const safeSec = Math.max(0, sec);
        const mins = Math.floor(safeSec / 60);
        const secs = safeSec % 60;
        return `${String(mins).padStart(2, "0")}:${String(secs).padStart(2, "0")}`;
    }

    const saved = loadSavedDraft();
    let restoredAny = false;

    if (saved && typeof saved === "object") {
        if (
            typeof saved.remainingSeconds === "number" &&
            Number.isFinite(saved.remainingSeconds) &&
            saved.remainingSeconds > 0 &&
            saved.remainingSeconds <= remainingSeconds
        ) {
            remainingSeconds = Math.floor(saved.remainingSeconds);
            restoredAny = true;
        }
        if (saved.answers && typeof saved.answers === "object") {
            Object.entries(saved.answers).forEach(([fieldName, val]) => {
                const target = quizForm.querySelector(
                    `input[name="${CSS.escape(fieldName)}"][value="${CSS.escape(String(val))}"]`
                );
                if (target) {
                    target.checked = true;
                    restoredAny = true;
                }
            });
        }
    }

    if (restoredAny && recoveryNotice) {
        recoveryNotice.style.display = "block";
    }

    if (timerEl) {
        timerEl.textContent = formatTime(remainingSeconds);
    }

    quizForm.addEventListener("change", saveDraftState);

    quizForm.addEventListener("submit", function (e) {
        if (isSubmitting) {
            e.preventDefault();
            return;
        }
        isSubmitting = true;
        clearDraftState();
        const submitBtn = quizForm.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = "Submitting...";
        }
    });

    const intervalId = setInterval(() => {
        if (isSubmitting) {
            clearInterval(intervalId);
            return;
        }
        remainingSeconds -= 1;
        if (timerEl) {
            timerEl.textContent = formatTime(remainingSeconds);
        }
        saveDraftState();

        if (remainingSeconds <= 0) {
            clearInterval(intervalId);
            isSubmitting = true;
            clearDraftState();
            const autoFlag = document.getElementById("submission-type-input");
            if (autoFlag) {
                autoFlag.value = "auto_timeout";
            }
            if (typeof quizForm.requestSubmit === "function") {
                quizForm.requestSubmit();
            } else {
                quizForm.submit();
            }
        }
    }, 1000);
})();