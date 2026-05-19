
function afficherContenu(element) {
    var contenu = element.querySelector('p').innerHTML;
    document.getElementById('contenu-affiche').innerHTML = contenu;
    document.getElementById('contenu-affiche').style.display = 'block';
}
