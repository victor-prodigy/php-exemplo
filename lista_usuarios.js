document.addEventListener("DOMContentLoaded", function () {
  const tabela = document.getElementById("tabelaUsuarios");

  fetch("lista_usuarios.php")
    .then(response => response.json())
    .then(usuarios => {
      tabela.innerHTML = ""; // limpa conteúdo inicial

      if (usuarios.length === 0) {
        tabela.innerHTML = "<tr><td colspan='5' class='text-center text-muted'>Nenhum usuário encontrado.</td></tr>";
        return;
      }

      usuarios.forEach(user => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${user.id}</td>
          <td>${user.nome}</td>
          <td>${user.email}</td>
          <td><span class="badge ${user.ativo === 'ativo' ? 'bg-success' : 'bg-danger'}">${user.ativo}</span></td>
          <td>${user.criado_em}</td>
        `;
        tabela.appendChild(tr);
      });
    })
    .catch(error => {
      tabela.innerHTML = `<tr><td colspan='5' class='text-danger text-center'>Erro ao carregar usuários</td></tr>`;
      console.error("Erro ao carregar:", error);
    });
});
