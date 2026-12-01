document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("voteModal");
    const selected = document.getElementById("selectedCandidate");
    const voteForm = document.getElementById("voteForm");
    document.querySelectorAll(".choose-btn").forEach((button) => {
        button.addEventListener("click", () => {
            if (!modal) return;
            selected.textContent = button.dataset.name || "kandidat ini";
            voteForm.action = button.dataset.voteUrl;
            modal.classList.add("show");
            modal.setAttribute("aria-hidden", "false");
        });
    });
    document.querySelectorAll("[data-close]").forEach((button) =>
        button.addEventListener("click", () => {
            modal?.classList.remove("show");
            modal?.setAttribute("aria-hidden", "true");
        }),
    );
    document.getElementById("togglePassword")?.addEventListener("click", () => {
        const input = document.getElementById("password");
        const button = document.getElementById("togglePassword");
        if (!input) return;
        input.type = input.type === "password" ? "text" : "password";
        button.textContent =
            input.type === "password" ? "Lihat" : "Sembunyikan";
    });
});
