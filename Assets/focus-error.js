const areaDisp = document.getElementById('area-disp');
const areaType = document.getElementById('area-type');
const focus_err = document.getElementById('focus-error');


function removeBlur() 
{
    areaDisp.classList.remove('blur');
    areaType.classList.remove('blur');
    focus_err.style.display ='none';
    areaType.focus();
}

function applyBlur() 
{
    areaDisp.classList.add('blur');
    areaType.classList.add('blur');
    focus_err.style.display ='flex';
}


areaType.addEventListener('click', removeBlur);
areaDisp.addEventListener('click', removeBlur);
focus_err.addEventListener('click', removeBlur);
areaType.addEventListener('focusout', applyBlur);


document.querySelectorAll('button').forEach(button => 
{
    button.addEventListener('click', applyBlur);
});


areaType.addEventListener('blur', () => {
    setTimeout(() => {
        if (
            document.activeElement !== areaType || document.activeElement !== areaDisp
        ) {
            applyBlur();
        }
    }, 0);
});

// Initial state
removeBlur();

