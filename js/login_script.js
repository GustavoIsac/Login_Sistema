document.getElementById("abrirCadastro").addEventListener("click", function(e) {
    e.preventDefault();
    document.getElementById("popupCadastro").style.display = "flex";
});

document.getElementById("fecharPopup").addEventListener("click", function() {
    document.getElementById("popupCadastro").style.display = "none";
});

window.addEventListener("click", function(e) {
    if (e.target.id === "popupCadastro") {
        document.getElementById("popupCadastro").style.display = "none";
    }
});
