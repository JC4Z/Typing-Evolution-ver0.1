function word_mode(word_limit)
{
    if (word_limit <=4 || word_limit === "")
    {
        alert("Invalid word Limit (Min:5w)! Default length (10w) loaded.");
        word_level_choose(); //enable the default value UI
        word_mode(10);
    }
    else
    {
        inputWrapper.handler = null;
        document.getElementById("stats").style.display = "none";
        document.getElementById("game").style.display = "initial";
        document.getElementById("rank").style.display = "flex";
        
        // Reset scroll position before rendering
        document.getElementById("para").style.marginTop = '0px';
    
        correctCount = 0;
        incorrectCount = 0;
        let curr_time = 0;
        
        // Step 1: Create a smaller list of n words (allowing duplicates)
        function getRandomWords(long_words_array, n) 
        {
            const compact_words = [];
    
            for (let i = 0; i < n; i++) 
            {
                const randomIndex = Math.floor(Math.random() * long_words_array.length);
                compact_words.push(long_words_array[randomIndex]);
            }
            return compact_words;
        }
    
        const reduced_arr = getRandomWords(words, word_limit);
    
        // Step 2: Shuffle the smaller list of words
        function shuffleArray(arr) {
            const array = arr.slice(); // make a copy
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
            return array;
        }
    
        //Create Baked
        const shuffled_arr = shuffleArray(reduced_arr);
        const joined_arr = shuffled_arr.join(' ') + ' ';
        const baked_words = [joined_arr];
    
    
            function render_words() 
        {
            const paraDiv = document.getElementById("para");
            paraDiv.innerHTML = "";  // clear existing content
    
            let r_index = Math.ceil(Math.random() * baked_words.length);
            const text = baked_words[r_index - 1];
            
            // Build a single HTML string with all spans
            let html = "";
            for (let char of text) {
                html += `<span>${char}</span>`;
            }
            
            paraDiv.innerHTML = html;  // assign once to DOM
        }
        render_words();
    
        //Initialize area-type
        type_area.value = "";
        inputWrapper.handler = s_type;
        let letter_index = 0;
    
        // type_area.addEventListener("keydown", function (event) {
        // if (event.key === "Enter" || event.key === "Backspace") {
        //     event.preventDefault(); // block enter bksp keys
        // }
        // });
    
    
        function s_type() 
        {
            const letter = document.getElementById("para").querySelectorAll("span");
            let typed_letter = type_area.value.split("")[letter_index];
            
    
            //Checking correct, incorrect and backspace logic
            if (typed_letter == null)
            {
                letter_index--;
    
                
                    if (letter_index >= 0) 
                {
                    // Remove styles and adjust counters accordingly
                    if (letter[letter_index].classList.contains("cor")) 
                    {
                        correctCount--;
    
                    } 
                    else if (letter[letter_index].classList.contains("incor")) 
                    {
                        incorrectCount--;
    
                    }
                }
    
                letter[letter_index].classList.remove("cor","incor");
            } 
            else 
            {
                if (letter[letter_index].innerText === typed_letter) 
                {
                    letter[letter_index].classList.add("cor");
    
                    correctCount++;
    
                    // Only count cor if it's not a space
                    // if (letter[letter_index].innerText !== " ") 
                    // {
                    //     correctCount++;
                    //     console.log("cor "+correctCount);
                    // }
                } 
                else 
                {
                    letter[letter_index].classList.add("incor");
                    incorrectCount++;
                }
                letter_index++;
            }
            
            // Check if we just finished typing the last letter
            if (letter_index === (letter.length)-1) // -1 only for Word mode
            {
                clearInterval(timerId);
                playEndSound();
                document.getElementById("game").style.display = "none";
                document.getElementById("stats").style.display = "flex";
                document.getElementById("stats").classList.add("res");
                document.getElementById("rank").style.display = "none";
    
                document.getElementById("wpm").innerText = ((correctCount/5)*(60/curr_time)).toFixed(1);
                document.getElementById("raw").innerText = (((correctCount+incorrectCount)/5)*(60/curr_time)).toFixed(1);
    
                document.getElementById("c-char").innerText = correctCount;
                document.getElementById("in-char").innerText = "/" + incorrectCount;
                document.getElementById("tot-char").innerText = "/" + (correctCount + incorrectCount);
                document.getElementById("mode").innerText = "words " + `${word_limit}`;
                document.getElementById("acr").innerText = ((correctCount/(correctCount + incorrectCount))*100).toFixed(1) + "%";
                document.getElementById('stats').scrollIntoView({
                    behavior: 'smooth'
                    });
                // For calling e.g., endTimer(), showResults(), etc.
            }
    
    
            //Invisible cursor to manage scrolling
            if (letter_index < letter.length) 
            {
                letter[letter_index].classList.add("cursor");
    
                const currentLetter = letter[letter_index]; // Get current letter position
                const letterTop = currentLetter.getBoundingClientRect().top;
                const areaTop = document.getElementById('area-disp').getBoundingClientRect().top; // Get the position of #area-disp
                const distanceFromAreaTop = letterTop - areaTop; // Calculate the distance of the letter from the top of #area-disp
    
                
                // Scroll logic based on letter position relative to #area-disp
                if (distanceFromAreaTop > 72) 
                {  
                    const para = document.getElementById("para");
                    const currentMargin = parseInt(para.style.marginTop || '0', 10);
                    para.style.marginTop = (currentMargin - 48) + 'px';
                } 
                else if (distanceFromAreaTop < 36) 
                {
                    const para = document.getElementById("para");
                    const currentMargin = parseInt(para.style.marginTop || '0', 10);
                    para.style.marginTop = (currentMargin + 48) + 'px';
                }
            }
        }
            
            
    
        //Calling Stopwatch Function when the user starts typing.
    
        // Start Stopwatch only once on first input
        let timerStarted = false; 
    
        type_area.addEventListener
        ("input", () => 
            {
                if (!timerStarted) 
                {
                    startStopwatch();
                    timerStarted = true;
                }
            }
        );
    
        //Stopwatch Sub-Program
        disp_time = document.getElementById("info");
        disp_time.innerText = "";
    
    
        clearInterval(timerId); // Clear any existing timer on function recall.
    
        function startStopwatch() 
        {
            clearInterval(timerId); // Clear any existing timer
    
            curr_time = 0; // declaring on a bigger scope
    
            timerId = setInterval
            (
                function () 
                {
                    curr_time++;
                    // Convert seconds to minutes and seconds
                    let minutes = Math.floor(curr_time / 60);
                    let secs = curr_time % 60;
    
                    // Pad seconds with leading zero if needed
                    let timeFormatted = minutes + ":" + (secs < 10 ? "0" + secs : secs);
                    disp_time.innerText = timeFormatted;
                    document.getElementById("length").innerText = timeFormatted;
                }, 1000
            );
        }
        document.getElementById("redo").setAttribute("onclick", `word_mode(${word_limit})`);
        document.getElementById("redo2").setAttribute("onclick", `word_mode(${word_limit})`);
    }   
}
    