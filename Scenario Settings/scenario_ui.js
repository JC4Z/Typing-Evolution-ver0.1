// Call function when the HTML Page linked with this js file loads 
scenario_ui();

// Hurray 



// ----------------------------- Get all main-op buttons -----------------------------
function scenario_ui()
{
  const main_sc_options = document.querySelectorAll('.main-op');
  
  const time_sc_options = document.querySelectorAll('.time-op');
  const word_sc_options = document.querySelectorAll('.word-op');

  
  // Select 1st main-op by default
  if (main_sc_options.length > 0) 
  {
    main_sc_options[0].classList.add('active');
  }
  time_level_choose(); // <-- FUNCTION CALL


  // Attach click events to main-op buttons
  main_sc_options.forEach
  (index => 
    {
    index.addEventListener
      ('click', () => 
        {
          //remove any active Sub-Options
          main_sc_options.forEach(index => index.classList.remove('active'));
          time_sc_options.forEach(index => index.classList.remove('active'));
          word_sc_options.forEach(index => index.classList.remove('active'));
          
          
          if (index.value === 'T') //If chosen Time mode
          {
            time_level_choose(); // <-- FUNCTION CALL
          } 
          else if (index.value === 'W') //If chosen Word mode
          {
            word_level_choose(); // <-- FUNCTION CALL
          }
          else if (index.value === 'S') //If chosen Story mode
          {
            story_level_choose(); // <-- FUNCTION CALL
          }

          index.classList.add('active');
        }
      );
    }
  );
}




// ----------------------------- Get all time-op buttons -----------------------------
function time_level_choose()
{
  disp_normal_mode(); // <-- FUNCTION CALL


  const time_sc_options = document.querySelectorAll('.time-op');
  const word_sc_options = document.querySelectorAll('.word-op');

  const story_sc_options = document.getElementById('story-list');

  // Select 1st time-op by default
  if (time_sc_options.length > 0) {
    time_sc_options[0].classList.add('active');
  }


  // time/word/story Level Sub-Options Switching
  time_sc_options.forEach
  ((index) => 
    {
      index.style.display = "inline-block";
    }
  );

  word_sc_options.forEach
  ((index) => 
    {
      index.style.display = "none";
    }
  );

  story_sc_options.style.display = "none";

  document.querySelector('.divider').style.display = 'inline-block'; // Show the '||' divider

  
  // Attach click events to time-op buttons
  time_sc_options.forEach
  (index => 
    {
    index.addEventListener
      ('click', () => 
        {
          time_sc_options.forEach(index => index.classList.remove('active'));
          index.classList.add('active');
        }
      );
    }
  );
}




// ----------------------------- Get all word-op buttons -----------------------------
function word_level_choose()
{
  disp_normal_mode(); // <-- FUNCTION CALL
  

  const time_sc_options = document.querySelectorAll('.time-op');
  const word_sc_options = document.querySelectorAll('.word-op');
  
  const story_sc_options = document.getElementById('story-list');

  // Select 1st word-op by default
  if (word_sc_options.length > 0) {
    word_sc_options[0].classList.add('active');
  }


  // time/word/story Level Sub-Options Switching
  time_sc_options.forEach
  ((index) => 
    {
      index.style.display = "none";
    }
  );

  word_sc_options.forEach
  ((index) => 
    {
      index.style.display = "inline-block";
    }
  );

  story_sc_options.style.display = "none";

  document.querySelector('.divider').style.display = 'inline-block'; // Show the '||' divider


  // Attach click events to word-op buttons
  word_sc_options.forEach
  (index => 
    {
    index.addEventListener
      ('click', () => 
        {
          word_sc_options.forEach(index => index.classList.remove('active'));
          index.classList.add('active');
        }
      );
    }
  );
}




// ----------------------------- Get all word-op buttons -----------------------------
function story_level_choose()
{
  disp_story_mode(); // <-- FUNCTION CALL


  const time_sc_options = document.querySelectorAll('.time-op');
  const word_sc_options = document.querySelectorAll('.word-op');
  
  const story_sc_options = document.getElementById('story-list');

  // time/word/Story Sub-Options Switching
  time_sc_options.forEach
  ((index) => 
    {
      index.style.display = "none";
    }
  );

  word_sc_options.forEach
  ((index) => 
    {
      index.style.display = "none";
    }
  );

  story_sc_options.style.display = "flex";

  document.querySelector('.divider').style.display = 'none'; // Hide the '||' divider
}




// ----------------------------- Manipulate Typing Space menu -----------------------------
function disp_normal_mode() 
{
  document.getElementById("area-type").classList.remove("story-type");
  document.getElementById("area-disp").classList.remove("story-disp");
  document.getElementById("area-type").classList.add("word-type");
  document.getElementById("area-disp").classList.add("word-disp");

  document.getElementById("story-list").classList.add("hidden");
  document.getElementById("virtual-keyboard").classList.remove("hidden");
}

function disp_story_mode() 
{
  document.getElementById("area-type").classList.add("story-type");
  document.getElementById("area-disp").classList.add("story-disp");
  document.getElementById("area-type").classList.remove("word-type");
  document.getElementById("area-disp").classList.remove("word-disp");

  document.getElementById("story-list").classList.remove("hidden");
  document.getElementById("virtual-keyboard").classList.add("hidden");
}

function playEndSound() {
  const audio = document.getElementById("scenario-end");
  audio.currentTime = 0; // Rewind to start
  audio.play();
}