function f_item_open(elem_id) 
{
    const card = document.getElementById(elem_id);
    if (!card) return;

    // Toggle display first
    if (card.style.display === 'block') {
        // Currently shown, so close it
        f_item_close(elem_id);
        document.removeEventListener('click', outsideClickHandler);
        return; // exit early
    }

    // If here, card is hidden or empty — so open it and load content
    fetch('../Assets/' + elem_id + '.html')
    .then(response => response.text())
    .then(content_load => 
    {
        card.innerHTML = content_load;
        card.style.display = 'block';

        setTimeout(() => 
        {
            document.addEventListener('click', outsideClickHandler);
        }, 0);
    });

    function outsideClickHandler(event) 
    {
        if (!card.contains(event.target)) 
        {
            f_item_close(elem_id);
            document.removeEventListener('click', outsideClickHandler);
        }
    }
}

function f_item_close() 
{
    const cards = document.getElementsByClassName('card');
    if (!cards || cards.length === 0) return;

    Array.from(cards).forEach(card => {
        card.style.display = 'none';
    });
}
