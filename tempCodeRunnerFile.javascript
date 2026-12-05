
// Search bar functionality
const searchBar = document.createElement('input');
searchBar.setAttribute('type', 'text');
searchBar.setAttribute('placeholder', 'Search...');
searchBar.classList.add('search-bar');

// Add event listener for search input
searchBar.addEventListener('input', (e) => {
    const searchTerm = e.target.value.toLowerCase();
    
    // Clear results if search is empty
    if (searchTerm === '') {
        clearResults();
        return;
    }
    
    // Filter and display results
    const results = performSearch(searchTerm);
    displayResults(results);
});

// Search function
function performSearch(term) {
    // Add your search logic here
    // This is a sample implementation
    const items = document.querySelectorAll('.searchable-item');
    return Array.from(items).filter(item => 
        item.textContent.toLowerCase().includes(term)
    );
}

// Display results function
function displayResults(results) {
    const resultsContainer = document.createElement('div');
    resultsContainer.classList.add('search-results');
    
    results.forEach(result => {
        const resultItem = document.createElement('div');
        resultItem.classList.add('result-item');
        resultItem.textContent = result.textContent;
        resultsContainer.appendChild(resultItem);
    });
    
    // Clear previous results
    clearResults();
    
    // Add new results
    document.body.appendChild(resultsContainer);
}

// Clear results function
function clearResults() {
    const existingResults = document.querySelector('.search-results');
    if (existingResults) {
        existingResults.remove();
    }
}

// Add search bar styles
const styles = `
    .search-bar {
        width: 300px;
        padding: 10px;
        font-size: 16px;
        border: 2px solid #ddd;
        border-radius: 5px;
        outline: none;
        transition: border-color 0.3s ease;
    }
    
    .search-bar:focus {
        border-color: #007bff;
    }
    
    .search-results {
        width: 300px;
        max-height: 300px;
        overflow-y: auto;
        margin-top: 5px;
        border: 1px solid #ddd;
        border-radius: 5px;
        background: white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .result-item {
        padding: 10px;
        border-bottom: 1px solid #eee;
        cursor: pointer;
    }
    
    .result-item:hover {
        background-color: #f5f5f5;
    }
`;

// Add styles to document
const styleSheet = document.createElement('style');
styleSheet.textContent = styles;
document.head.appendChild(styleSheet);

// Add search bar to document
document.body.appendChild(searchBar);