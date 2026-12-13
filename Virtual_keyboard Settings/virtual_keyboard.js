// Dynamically load the virtual keyboard HTML into the container
fetch('../Virtual_keyboard Settings/virtual_keyboard.html')
    .then(response => response.text())
    .then(html => {
        document.getElementById('virtual-keyboard').innerHTML = html;
    })
    .catch(error => console.error('Error loading the virtual keyboard HTML:', error));



// Listen for keydown events globally
document.addEventListener('keydown', (e) => {
    const key = e.key.toUpperCase(); // Get the key value
    let keyBtn;
    
if (key === " ") {
    // Handle spacebar separately
    keyBtn = document.querySelector('.spacebar');
} else {
    // Find corresponding key button by value
    keyBtn = [...document.querySelectorAll('.key')]
    .find(btn => btn.value === key);
}

if (keyBtn) {
    // Apply hover effect manually (same as :hover)
    keyBtn.style.color = getComputedStyle(document.documentElement).getPropertyValue('--hypercolor');
    keyBtn.style.backgroundColor = getComputedStyle(document.documentElement).getPropertyValue('--primarycolor');
    
    // Key press sound effect
    playSound();
    // Revert after short delay
    setTimeout(() => {
    keyBtn.style.color = '';
    keyBtn.style.backgroundColor = '';
    }, 100);
}
});

 function playSound() {
    const audio = document.getElementById("click-sound");
    audio.currentTime = 0; // Rewind to start
    audio.play();
  }
