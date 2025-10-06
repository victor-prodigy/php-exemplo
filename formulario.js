document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("meuFormulario");

  form.addEventListener("submit", function (e) {
    const nome = document.getElementById("nome").value.trim();
    const email = document.getElementById("email").value.trim();

    if (nome === "" || email === "") {
      alert("Por favor, preencha todos os campos.");
      e.preventDefault();
    }
  })
})