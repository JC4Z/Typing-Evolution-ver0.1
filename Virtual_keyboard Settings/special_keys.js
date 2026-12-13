//CAPS LOCK script
const caps_press = document.getElementById("main-stuff");
const capsWarning = document.getElementById("caps-info");

// Check Caps Lock on any key press
caps_press.addEventListener("keydown", function (e) {
  if (e.getModifierState && e.getModifierState("CapsLock")) {
    capsWarning.style.display = "flex";
  } else {
    capsWarning.style.display = "none";
  }
});



//REDO Button Script
document.addEventListener("keydown", function (event) {
    // Check if Tab was pressed
    if (event.key === "Tab") {
        // Temporarily track that Tab was pressed
        tabPressed = true;
    }

    // Check if Enter was pressed after Tab
    if (event.key === "Enter" && tabPressed) {
        event.preventDefault(); // Prevent default behavior (optional)
        document.getElementById("redo").click(); // Trigger the button
        document.getElementById("redo").classList.add("bsp-active");
        setTimeout(() => document.getElementById("redo").classList.remove("bsp-active"), 69); //simulate visual click
        document.getElementById("redo2").click(); // Trigger the button
        tabPressed = false; // Reset the flag
        areaType.focus();
        removeBlur();
        Upgo();
    }
});

// Reset flag if any other key is pressed
document.addEventListener("keyup", function (event) {
    if (event.key !== "Tab") {
        tabPressed = false;
    }
});

let tabPressed = false;



// BACKSPACE Button Toggle Script
toggleBtn = document.getElementById('bsp-toggle');
toggleBtn.textContent = `Backspace:[ON]`;

toggleBtn.addEventListener
("click", () => 
    {
    if (blocking) 
    {
        type_area.removeEventListener("keydown", blockKeyHandler);
        toggleBtn.classList.remove("bsp-active");
    } else 
    {
        type_area.addEventListener("keydown", blockKeyHandler);
        toggleBtn.classList.add("bsp-active");
    }

    blocking = !blocking;
    toggleBtn.textContent = `Backspace:[${blocking ? 'OFF' : 'ON'}]`;
    }
);

function blockKeyHandler(event) 
{
    if (event.key === "Backspace") 
    {
        event.preventDefault();
    }
}

//Scroll UP function
function Upgo()
{
    document.getElementById('info').scrollIntoView(
    {
        behavior: 'smooth'
    });
}


let blocking = false; //default ON