document.addEventListener("DOMContentLoaded", () => {
  const current = location.pathname.split("/").pop();
  const activeMap = {"user-home.html":"home","user-registration.html":"registration",
                     "user-payments.html":"payments","user-schedule.html":"schedule",
                     "user-profile.html":"profile","user-settings.html":"settings",
                     "user-announcement.html":"announcement"};
  document.querySelectorAll("[data-page]").forEach(link => {
    if (link.dataset.page === activeMap[current]) link.classList.add("active");
  });
  document.querySelectorAll(".demo-form:not([data-backend-form])").forEach(form => {
    form.addEventListener("submit", event => {
      event.preventDefault();
      if (!form.reportValidity()) return;
      alert(form.dataset.message || "Demo only: this form is not connected to a backend.");
    });
  });
});
function togglePassword(id, button) {
  const field = document.getElementById(id);
  field.type = field.type === "password" ? "text" : "password";
  button.textContent = field.type === "password" ? "Show" : "Hide";
}
function showNotice(title, message) {
  document.getElementById("notice-title").textContent = title;
  document.getElementById("notice-message").textContent = message;
  document.getElementById("notice-modal").hidden = false;
}

