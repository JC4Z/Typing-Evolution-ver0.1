function theme_menu() {
  fetch('../Theme Settings/theme_names.csv')
    .then(response => {
      if (!response.ok) throw new Error('Theme List not found or cannot be read.');
      return response.text();
    })
    .then(text => {
      const theme_name = text.split(',').map(opt => opt.trim());

      const ul = document.getElementById('theme-list');
      ul.innerHTML = ''; // Clear existing list items

      theme_name.forEach(option => {
        const li = document.createElement('li');

        // Display text: remove ".css" for cleaner UI
        const displayName = option.replace(/\.css$/i, '');
        li.textContent = displayName;

        // Keep full value with .css for internal use
        li.setAttribute('data-value', option);

        // On click, load the corresponding theme
        li.addEventListener('click', () => {
          const selectedTheme = li.getAttribute('data-value');
          console.log(selectedTheme);

          document.getElementById('theme-stylesheet')
                  .setAttribute('href', '../Theme Settings/Theme List/' + selectedTheme);

          sessionStorage.setItem('selectedTheme', selectedTheme);

          // Hide the list after selecting a theme (optional)
          ul.style.display = 'none';
        });

        ul.appendChild(li);
      });

      ul.style.display = (ul.style.display === 'block') ? 'none' : 'block';
      
      const opener = document.getElementById('theme');

      document.addEventListener('click', function handleClickOutside(event) 
      {
      // Check if the click target is outside the theme list
        if (!ul.contains(event.target) && event.target !== opener)
          {
          ul.style.display = 'none';
          document.removeEventListener('click', handleClickOutside);
          }
      });
    })
    .catch(err => {
      const ul = document.getElementById('theme-list');
      ul.innerHTML = `<li>Error: ${err.message}</li>`;
    });
}
