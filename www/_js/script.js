const menuButton = document.querySelectorAll('.menu-button');
const menu = document.querySelectorAll('.menu');

for (let i = 0; i < menuButton.length; i++) {
  menuButton[i].addEventListener('click', () => {
    const expanded = menuButton[i].getAttribute('aria-expanded') === 'true' || false;
    menuButton[i].setAttribute('aria-expanded', !expanded);
    menu[i].style.display = expanded ? 'none' : 'block';
  });
  
  // Fermez le menu si l'utilisateur clique ailleurs dans le document
  document.addEventListener('click', (event) => {
    if (!menu[i].contains(event.target) && event.target !== menuButton[i]) {
      menuButton[i].setAttribute('aria-expanded', 'false');
      menu[i].style.display = 'none';
    }
  });
  
}
