document.addEventListener("DOMContentLoaded", function () {
    var body = document.body;

    if (!body) {
        return;
    }

    enforceSignupGate();
    showSignupSuccessBanner();

    if (body.classList.contains("home-page")) {
        initializeWelcomeMessage();
        initializeHomeInteractions();
    }

    if (body.classList.contains("contact-page")) {
        initializeContactFormValidation();
        initializeFaqToggles();
    }

    if (body.classList.contains("gallery-page")) {
        initializeGallerySelection();
    }
});

function initializeWelcomeMessage() {
    var storedName = localStorage.getItem("gameOnUserName");
    var userName = storedName;

    if (!userName) {
        var enteredName = prompt("Welcome to Game On Rentals! What is your name?");
        userName = enteredName && enteredName.trim() ? enteredName.trim() : "Gamer";
        localStorage.setItem("gameOnUserName", userName);
    }

    var firstSection = document.querySelector(".home-page section");

    if (!firstSection) {
        return;
    }

    var welcomeMessage = document.createElement("p");
    welcomeMessage.className = "welcome-banner";
    welcomeMessage.textContent = "Welcome, " + userName + "! Ready to level up your next game night?";

    firstSection.insertBefore(welcomeMessage, firstSection.firstChild);
}

function enforceSignupGate() {
    var currentPath = window.location.pathname.toLowerCase();
    var currentFile = currentPath.substring(currentPath.lastIndexOf("/") + 1) || "index.html";
    var publicFiles = ["signup.html", "signup_submit.php", "users.php", "edit_user.php", "delete_user.php", "db_connect.php", "mysql.php"];
    var hasAccessCookie = document.cookie.split(";").some(function (cookieItem) {
        return cookieItem.trim().indexOf("site_member=1") === 0;
    });

    if (publicFiles.indexOf(currentFile) !== -1) {
        return;
    }

    if (!hasAccessCookie) {
        var redirectTarget = encodeURIComponent(currentFile || "index.html");
        window.location.href = "signup.html?redirect=" + redirectTarget;
    }
}

function showSignupSuccessBanner() {
    var params = new URLSearchParams(window.location.search);
    if (params.get("signup") !== "success") {
        return;
    }

    var firstSection = document.querySelector(".site-page section");
    if (!firstSection) {
        return;
    }

    var notice = document.createElement("p");
    notice.className = "welcome-banner";
    notice.textContent = "Signup complete. You can now use the website.";
    firstSection.insertBefore(notice, firstSection.firstChild);
}

function initializeHomeInteractions() {
    var firstSection = document.querySelector(".home-page section");

    if (!firstSection) {
        return;
    }

    var actionsWrap = document.createElement("div");
    actionsWrap.className = "home-js-actions";

    var tipButton = document.createElement("button");
    tipButton.type = "button";
    tipButton.className = "js-action-btn";
    tipButton.textContent = "Show Gaming Tip";

    var themeButton = document.createElement("button");
    themeButton.type = "button";
    themeButton.className = "js-action-btn";
    themeButton.textContent = "Switch Accent Color";

    var tipText = document.createElement("p");
    tipText.className = "home-tip is-hidden";
    tipText.textContent = "Pro tip: Rent one story game and one multiplayer title so your weekend stays fresh.";

    actionsWrap.appendChild(tipButton);
    actionsWrap.appendChild(themeButton);
    actionsWrap.appendChild(tipText);
    firstSection.appendChild(actionsWrap);

    tipButton.addEventListener("click", function () {
        var nowHidden = tipText.classList.toggle("is-hidden");
        tipButton.textContent = nowHidden ? "Show Gaming Tip" : "Hide Gaming Tip";
    });

    themeButton.addEventListener("click", function () {
        document.body.classList.toggle("alt-accent");
        themeButton.textContent = document.body.classList.contains("alt-accent")
            ? "Use Default Accent"
            : "Switch Accent Color";
    });
}

function initializeContactFormValidation() {
    var form = document.querySelector(".contact-form");

    if (!form) {
        return;
    }

    var feedback = document.createElement("p");
    feedback.className = "form-feedback";
    feedback.setAttribute("aria-live", "polite");
    form.insertBefore(feedback, form.firstChild);

    var requiredFields = form.querySelectorAll("[required]");

    requiredFields.forEach(function (field) {
        var eventName = field.tagName.toLowerCase() === "select" ? "change" : "input";

        field.addEventListener(eventName, function () {
            clearFieldError(field);
            if (feedback.classList.contains("error")) {
                feedback.textContent = "";
                feedback.className = "form-feedback";
            }
        });
    });

    form.addEventListener("submit", function (event) {
        var missingLabels = [];

        requiredFields.forEach(function (field) {
            clearFieldError(field);

            var rawValue = typeof field.value === "string" ? field.value.trim() : field.value;

            if (!rawValue) {
                missingLabels.push(getFieldLabel(field));
                setFieldError(field, "This field is required.");
            }
        });

        if (missingLabels.length > 0) {
            event.preventDefault();
            feedback.className = "form-feedback error";
            feedback.textContent = "Please complete the required fields: " + missingLabels.join(", ") + ".";
            return;
        }

        event.preventDefault();
        feedback.className = "form-feedback success";
        feedback.textContent = "Message sent successfully. Thank you for contacting Game On Rentals!";
        form.reset();
        requiredFields.forEach(clearFieldError);
    });
}

function initializeFaqToggles() {
    var faqSectionHeading = Array.from(document.querySelectorAll(".contact-page section h2")).find(function (heading) {
        return heading.textContent.trim() === "Frequently Asked Questions";
    });

    if (!faqSectionHeading) {
        return;
    }

    var faqSection = faqSectionHeading.closest("section");

    if (!faqSection) {
        return;
    }

    var faqItems = faqSection.querySelectorAll("div");

    faqItems.forEach(function (item) {
        var question = item.querySelector("h3");
        var answer = item.querySelector("p");

        if (!question || !answer) {
            return;
        }

        answer.classList.add("faq-answer", "is-hidden");
        question.classList.add("faq-question");
        question.setAttribute("tabindex", "0");
        question.setAttribute("role", "button");

        var toggleAnswer = function () {
            answer.classList.toggle("is-hidden");
            question.classList.toggle("open");
        };

        question.addEventListener("click", toggleAnswer);
        question.addEventListener("keydown", function (keyboardEvent) {
            if (keyboardEvent.key === "Enter" || keyboardEvent.key === " ") {
                keyboardEvent.preventDefault();
                toggleAnswer();
            }
        });
    });
}

function initializeGallerySelection() {
    var cards = document.querySelectorAll(".gallery-page .flip-card");
    var hero = document.querySelector(".gallery-hero");

    if (!cards.length || !hero) {
        return;
    }

    var status = document.createElement("p");
    status.className = "gallery-selection-status";
    status.textContent = "Click any game card to highlight your current pick.";
    hero.appendChild(status);

    cards.forEach(function (card) {
        card.addEventListener("click", function () {
            cards.forEach(function (otherCard) {
                otherCard.classList.remove("selected-card");
            });

            card.classList.add("selected-card");

            var caption = card.querySelector("figcaption");
            if (caption) {
                status.textContent = "Selected: " + caption.textContent;
            }
        });
    });
}

function setFieldError(field, message) {
    field.classList.add("invalid-field");

    var existingError = field.parentElement.querySelector(".field-error");
    if (existingError) {
        existingError.textContent = message;
        return;
    }

    var errorText = document.createElement("small");
    errorText.className = "field-error";
    errorText.textContent = message;
    field.parentElement.appendChild(errorText);
}

function clearFieldError(field) {
    field.classList.remove("invalid-field");

    var existingError = field.parentElement.querySelector(".field-error");
    if (existingError) {
        existingError.remove();
    }
}

function getFieldLabel(field) {
    if (!field.id) {
        return field.name || "Field";
    }

    var label = document.querySelector("label[for='" + field.id + "']");
    return label ? label.textContent.trim() : field.name || "Field";
}
