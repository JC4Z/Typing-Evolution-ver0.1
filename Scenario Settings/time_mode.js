//global varaibles 
let timerId = null;
let correctCount;
let incorrectCount;


//headache inducing piece of code that changes the entire game, dang it, spent 2hrs on this sh*!
type_area = document.getElementById('area-type');


function inputWrapper(event) 
{
    if (typeof inputWrapper.handler === "function") 
    {
        inputWrapper.handler(event);
    }
}
inputWrapper.handler = null; // initial handler is null

// Add the event listener once
type_area.addEventListener("input", inputWrapper);

function time_mode(time_limit)
{   
    if (time_limit <=1 || time_limit === "")
    {
        alert("Invalid Time Limit (Min: 2s)! Default duration (15s) loaded.");
        time_level_choose(); //enable the default value UI
    }
    else
    {
        inputWrapper.handler = null;
        document.getElementById("stats").style.display = "none";
        document.getElementById("game").style.display = "initial";
        document.getElementById("rank").style.display = "flex";

        // Reset scroll position before rendering
        document.getElementById("para").style.marginTop = '0px';

        let word_limit = 0;
        correctCount = 0;
        incorrectCount = 0;

        
        if (time_limit <=60)
        {
            word_limit = 350;
        }
        else
        {
            word_limit = 700;
        }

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
        const baked_words = [joined_arr]; // final array ready to serve


        //Render Words on area-disp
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

        //Initialize area-type and Timer
        type_area.value = "";
        inputWrapper.handler = s_type;
        let letter_index = 0;
        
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
                        // if (letter[letter_index].innerText !== " ") 
                        // {
                            correctCount--;
                        // }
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
                } 
                else 
                {
                    letter[letter_index].classList.add("incor");
                    incorrectCount++;
                }
                letter_index++;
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

        
        
        //Calling Timer Function when the user starts typing.

        // Start timer only once on first input
        let timerStarted = false; 

        type_area.addEventListener
        ("input", () => 
            {
                if (!timerStarted) 
                {
                    startTimer(time_limit - 1);
                    timerStarted = true;  
                }
            }
        );

        //Timer Sub-Program
        disp_time = document.getElementById("info");
        disp_time.innerText = "";


        clearInterval(timerId); // Clear any existing timer on function recall.

        function startTimer(seconds) 
        {
            clearInterval(timerId); // Clear any existing timer

            let curr_time = seconds;

            timerId = setInterval
            (
                function () 
                {
                    // Convert seconds to minutes and seconds
                    let minutes = Math.floor(curr_time / 60);
                    let secs = curr_time % 60;

                    // Pad seconds with leading zero if needed
                    let timeFormatted = minutes + ":" + (secs < 10 ? "0" + secs : secs);
                    disp_time.innerText = timeFormatted;

                    if (curr_time <= 0) 
                    {
                        clearInterval(timerId);
                        playEndSound();
                        document.getElementById("game").style.display = "none";
                        document.getElementById("stats").style.display = "flex";
                        document.getElementById("rank").style.display = "none";

                        document.getElementById("wpm").innerText = ((correctCount/5)*(60/time_limit)).toFixed(1);
                        document.getElementById("raw").innerText = (((correctCount+incorrectCount)/5)*(60/time_limit)).toFixed(1);

                        if (time_limit <=59)
                        {
                            document.getElementById("length").innerText = "0:"+time_limit;
                        } else if (time_limit == 60)
                        {
                            document.getElementById("length").innerText = "1:00";
                        } else if (time_limit == 120)
                        {
                            document.getElementById("length").innerText = "2:00";
                        } else
                        {
                            document.getElementById("length").innerText = "Custom";
                        }

                        document.getElementById("c-char").innerText = correctCount;
                        document.getElementById("in-char").innerText = "/" + incorrectCount;
                        document.getElementById("tot-char").innerText = "/" + (correctCount + incorrectCount);
                        document.getElementById("mode").innerText = "Timed " + `${time_limit}`;
                        document.getElementById("acr").innerText = ((correctCount/(correctCount + incorrectCount))*100).toFixed(1) + "%";

                        document.getElementById('stats').scrollIntoView({
                            behavior: 'smooth'
                        });

                        if(time_limit == 15)
                        {
                            const wpm = parseFloat(((correctCount / 5) * (60 / time_limit)).toFixed(1));
                            const acr = parseFloat(((correctCount / (correctCount + incorrectCount)) * 100).toFixed(1));

                            fetch('../Database Settings/update_score.php', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({
                                    wpm: wpm,
                                    acr: acr
                                })
                            })
                            // .then(data => {
                            //     console.log('Server response:', data);
                            // })
                            .catch(error => {
                                console.error('Error:', error);
                            });
                            
                        }
                    }
                    curr_time--;
                }, 1000
            );
        }
        document.getElementById("redo").setAttribute("onclick", `time_mode(${time_limit})`);
        document.getElementById("redo2").setAttribute("onclick", `time_mode(${time_limit})`);
    }
}

time_mode(15); //Since Time 15s is default when page loads.