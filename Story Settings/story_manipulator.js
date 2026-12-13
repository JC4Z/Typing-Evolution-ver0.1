// function to load story file content.
async function loadTextFileToParagraphs(filePath) 
{
    try {
        const response = await fetch(filePath);
        if (!response.ok) throw new Error('Failed to load file.');

        const text = await response.text();

        const paragraphs = text
            .split(/\n\s*\n/)
            .map(p => p.trim())
            .filter(p => p !== '');

        return paragraphs;
    } 
    catch (err) 
    {
        console.error('Error reading file:', err);
        return [];
    }
}

// function to print the loaded story file content.
function populateStoryMenu() {
    fetch('../Story Settings/story_names.csv').then
    (response => 
        {
            if (!response.ok) throw new Error('Could not load story list.');
            return response.text();
        }
    )
    .then
    (csvText => 
        {
            const storyList = csvText.split(',').map(name => name.trim());

            const select = document.getElementById('story-menu');
            select.innerHTML = ''; // Clear all options

            storyList.forEach
            (filename => 
                {
                    const option = document.createElement('option');
                    option.value = filename;
                    option.textContent = filename.replace(/\.txt$/i, ''); //remove .txt for display
                    select.appendChild(option);
                }
            );
        }
    )
    .catch
    (error => 
        {
            console.error('Error loading story list:', error);
        }
    );
}