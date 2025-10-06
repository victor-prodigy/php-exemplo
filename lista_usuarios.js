document.addEventListener("DOMContentLoaded", carregarUsuarios);

function carregarUsuarios() {
  fetch("lista_usuarios.php")
    .then(res => res.json())
    .then(dados => {
      const tabela = document.getElementById("tabelaUsuarios");
      tabela.innerHTML = "";

      dados.forEach(usuario => {
        const linha = `
          <tr>
            <td>${usuario.id}</td>
            <td>${usuario.nome}</td>
            <td>${usuario.email}</td>
            <td>${usuario.status}</td>
            <td>
              <button class="btn btn-danger btn-sm" onclick="deletarUsuario(${usuario.id})">
                <i class="fa-solid fa-trash"></i>
              </button>
            </td>
          </tr>
        `;
        tabela.innerHTML += linha;
      });
    })
    .catch(err => console.error("Erro ao carregar usuários:", err));
}

function deletarUsuario(id) {
  if (confirm("Tem certeza que deseja excluir este usuário?")) {
    fetch(`delete_usuario.php?id=${id}`, { method: "GET" })
      .then(res => res.text())
      .then(msg => {
        alert(msg);
        carregarUsuarios(); // Atualiza a lista após deletar
      })
      .catch(err => console.error("Erro ao deletar:", err));
  }
}
